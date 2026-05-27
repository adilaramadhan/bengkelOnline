<?php

namespace App\Http\Controllers\Cabang;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KonfirmasiPembelianController extends Controller
{
    public function index(Request $request): View
    {
        $filter = $request->query('status', 'semua');
        $perPage = 20;
        $page = max(1, (int) $request->get('page', 1));

        $groupQuery = Pembelian::query()
            ->select('pesanan_id')
            ->selectRaw('MAX(tanggal_transaksi) as latest')
            ->groupBy('pesanan_id')
            ->orderByDesc('latest');

        if ($filter && $filter !== 'semua') {
            $groupQuery->havingRaw('MIN(status) = ? AND MAX(status) = ?', [$filter, $filter]);
        }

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
                'user' => $first?->user,
                'items' => $items,
                'total_bayar' => $items->sum('total_bayar'),
                'status' => $first?->status,
                'metode_pembayaran' => $first?->metode_pembayaran,
                'resi_pengiriman' => $first?->resi_pengiriman,
            ];
        })->values()->all();

        $pembelians = new LengthAwarePaginator(
            $orderSummaries,
            $total,
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('cabang.konfirmasi-pembelian.index', compact('pembelians', 'filter'));
    }

    public function update(Request $request, string $pesanan_id): RedirectResponse
    {
        $lines = Pembelian::query()
            ->where('pesanan_id', $pesanan_id)
            ->with('produk')
            ->lockForUpdate()
            ->get();

        if ($lines->isEmpty()) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $first = $lines->first();
        $old = $first->status;

        if (in_array($old, ['selesai', 'rejected'], true)) {
            return back()->with('error', 'Transaksi ini sudah final dan tidak dapat diubah.');
        }

        $rules = [
            'status' => ['required', 'in:diproses,dikirim,selesai,rejected'],
        ];

        if ($request->input('status') === 'dikirim') {
            $rules['resi'] = ['required', 'file', 'max:4096', 'mimes:jpg,jpeg,png,pdf,webp'];
        }

        $data = $request->validate($rules);
        $newStatus = $data['status'];

        $allowed = match ($old) {
            'pending' => ['diproses', 'selesai', 'rejected'],
            'diproses' => ['dikirim', 'selesai', 'rejected'],
            'dikirim' => ['selesai', 'rejected'],
            default => [],
        };

        if (! in_array($newStatus, $allowed, true)) {
            return back()->with('error', 'Perubahan status tidak diizinkan.');
        }

        if ($newStatus === 'dikirim' && $old !== 'diproses') {
            return back()->with('error', 'Status Dikirim hanya dari Diproses.');
        }

        $resiPath = null;
        if ($newStatus === 'dikirim' && $request->hasFile('resi')) {
            $resiPath = $request->file('resi')->store('resi', 'public');
        }

        if ($newStatus === 'rejected' && in_array($old, ['pending', 'diproses', 'dikirim'], true)) {
            foreach ($lines as $line) {
                $produk = $line->produk;
                if ($produk) {
                    $produk->increment('stok', $line->jumlah);
                }
            }
        }

        $update = ['status' => $newStatus];
        if ($resiPath) {
            $update['resi_pengiriman'] = $resiPath;
        }

        Pembelian::syncGroup($pesanan_id, $update);

        return redirect()->route('cabang.konfirmasi-pembelian.index')->with('success', 'Status pesanan diperbarui.');
    }
}
