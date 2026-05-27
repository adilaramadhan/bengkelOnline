<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Pembelian;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PembelianController extends Controller
{
    public function index(Request $request): View
    {
        $perPage = 15;
        $page = max(1, (int) $request->get('page', 1));

        $groupQuery = Pembelian::query()
            ->where('user_id', Auth::id())
            ->select('pesanan_id')
            ->selectRaw('MAX(tanggal_transaksi) as latest')
            ->groupBy('pesanan_id')
            ->orderByDesc('latest');

        $groups = $groupQuery->get();
        $total = $groups->count();
        $slice = $groups->slice(($page - 1) * $perPage, $perPage)->values();
        $pesananIds = $slice->pluck('pesanan_id');

        $lines = Pembelian::query()
            ->whereIn('pesanan_id', $pesananIds)
            ->with(['user', 'produk'])
            ->orderBy('kode_produk')
            ->get()
            ->groupBy('pesanan_id');

        $orderSummaries = $pesananIds->map(function ($pid) use ($lines) {
            $items = $lines->get($pid, collect());
            $first = $items->first();

            return (object) [
                'pesanan_id' => $pid,
                'tanggal_transaksi' => $first?->tanggal_transaksi,
                'items' => $items,
                'total_bayar' => $items->sum('total_bayar'),
                'status' => $first?->status,
                'metode_pembayaran' => $first?->metode_pembayaran,
            ];
        })->values()->all();

        $pembelians = new LengthAwarePaginator(
            $orderSummaries,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('customer.pembelian.index', compact('pembelians'));
    }

    public function show(string $pesananId): View
    {
        $lines = Pembelian::query()
            ->where('pesanan_id', $pesananId)
            ->where('user_id', Auth::id())
            ->with('produk')
            ->orderBy('kode_produk')
            ->get();

        abort_if($lines->isEmpty(), 404);

        $first = $lines->first();

        return view('customer.pembelian.show', [
            'pesananId' => $pesananId,
            'lines' => $lines,
            'total' => $lines->sum('total_bayar'),
            'tanggal' => $first->tanggal_transaksi,
            'status' => $first->status,
            'metode' => $first->metode_pembayaran,
            'resiPengiriman' => $first->resi_pengiriman,
        ]);
    }

    public function create(Produk $produk): RedirectResponse
    {
        return redirect()->route('produk.show', $produk);
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        if (! $user->hasCompleteShippingProfile()) {
            return redirect()
                ->route('profile.edit')
                ->with('warning', 'Lengkapi alamat dan nomor HP di profil terlebih dahulu sebelum checkout.');
        }

        $ids = $request->query('selected', []);
        if (! is_array($ids)) {
            $ids = [$ids];
        }
        $ids = array_values(array_filter($ids));

        if ($ids === []) {
            return redirect()
                ->route('customer.keranjang.index')
                ->with('warning', 'Pilih minimal satu item di keranjang untuk checkout.');
        }

        $items = Keranjang::query()
            ->where('user_id', Auth::id())
            ->whereIn('id', $ids)
            ->with('produk.kategori')
            ->get();

        if ($items->isEmpty()) {
            return redirect()
                ->route('customer.keranjang.index')
                ->with('error', 'Item yang dipilih tidak ditemukan.');
        }

        foreach ($items as $row) {
            if (! $row->produk || $row->produk->stok < $row->jumlah) {
                return redirect()
                    ->route('customer.keranjang.index')
                    ->with('error', 'Stok tidak mencukupi untuk salah satu produk. Sesuaikan jumlah di keranjang.');
            }
        }

        $total = $items->sum(fn (Keranjang $row) => $row->lineSubtotal());
        $ids = $items->pluck('id')->all();

        return view('customer.pembelian.checkout', compact('items', 'total', 'ids'));
    }

    public function checkoutConfirm(Request $request): RedirectResponse
    {
        $user = $request->user();
        if (! $user->hasCompleteShippingProfile()) {
            return redirect()
                ->route('profile.edit')
                ->with('warning', 'Lengkapi alamat dan nomor HP di profil sebelum checkout.');
        }

        $data = $request->validate([
            'selected' => ['required', 'array', 'min:1'],
            'selected.*' => [
                'required',
                'string',
                Rule::exists('keranjang', 'id')->where('user_id', Auth::id()),
            ],
            'metode_pembayaran' => ['required', 'in:bank,qris'],
        ]);

        return DB::transaction(function () use ($data) {
            $items = Keranjang::query()
                ->where('user_id', Auth::id())
                ->whereIn('id', $data['selected'])
                ->lockForUpdate()
                ->with('produk')
                ->get();

            if ($items->count() !== count($data['selected'])) {
                return redirect()
                    ->route('customer.keranjang.index')
                    ->with('error', 'Item keranjang tidak valid.');
            }

            $pesananId = (string) Str::uuid();
            $metode = $data['metode_pembayaran'];

            foreach ($items as $row) {
                $produk = Produk::query()->where('kode_produk', $row->kode_produk)->lockForUpdate()->first();
                if (! $produk || $produk->stok < $row->jumlah) {
                    return redirect()
                        ->route('customer.keranjang.index')
                        ->with('error', 'Stok tidak mencukupi. Periksa keranjang Anda.');
                }

                $lineTotal = $produk->harga * $row->jumlah;

                Pembelian::create([
                    'user_id' => Auth::id(),
                    'pesanan_id' => $pesananId,
                    'kode_produk' => $produk->kode_produk,
                    'jumlah' => $row->jumlah,
                    'total_bayar' => $lineTotal,
                    'tanggal_transaksi' => now(),
                    'status' => 'pending',
                    'metode_pembayaran' => $metode,
                ]);

                $produk->decrement('stok', $row->jumlah);
                $row->delete();
            }

            return redirect()
                ->route('customer.pembelian.index')
                ->with('success', 'Pesanan berhasil dibuat. Menunggu verifikasi admin cabang.');
        });
    }
}
