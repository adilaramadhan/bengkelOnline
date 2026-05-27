<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Keranjang;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KeranjangController extends Controller
{
    public function index(): View
    {
        $items = Keranjang::query()
            ->where('user_id', Auth::id())
            ->with('produk.kategori')
            ->orderBy('updated_at', 'desc')
            ->get();

        $total = $items->sum(fn (Keranjang $row) => $row->lineSubtotal());

        return view('customer.keranjang.index', compact('items', 'total'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode_produk' => ['required', 'exists:produk,kode_produk'],
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $produk = Produk::query()->where('kode_produk', $data['kode_produk'])->firstOrFail();

        if ($produk->stok < 1) {
            return back()->with('error', 'Stok produk habis.');
        }

        if ($data['jumlah'] > $produk->stok) {
            return back()->with('error', 'Jumlah melebihi stok tersedia (maks. '.$produk->stok.').');
        }

        $row = Keranjang::query()
            ->where('user_id', Auth::id())
            ->where('kode_produk', $produk->kode_produk)
            ->first();

        if ($row) {
            $newJumlah = $row->jumlah + $data['jumlah'];
            if ($newJumlah > $produk->stok) {
                return back()->with('error', 'Total di keranjang melebihi stok (maks. '.$produk->stok.').');
            }
            $row->jumlah = $newJumlah;
            $row->save();
        } else {
            Keranjang::create([
                'user_id' => Auth::id(),
                'kode_produk' => $produk->kode_produk,
                'jumlah' => $data['jumlah'],
            ]);
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function update(Request $request, Keranjang $keranjang): RedirectResponse|JsonResponse
    {
        abort_unless($keranjang->user_id === Auth::id(), 403);

        $data = $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $produk = $keranjang->produk;
        if ($data['jumlah'] > $produk->stok) {
            if ($request->wantsJson()) {
                return response()->json(['message' => 'Stok maksimal '.$produk->stok.'.'], 422);
            }

            return back()->with('error', 'Stok maksimal '.$produk->stok.'.');
        }

        $keranjang->jumlah = $data['jumlah'];
        $keranjang->save();

        if ($request->wantsJson()) {
            $keranjang->load('produk');
            $items = Keranjang::query()
                ->where('user_id', Auth::id())
                ->with('produk')
                ->get();
            $grandTotal = $items->sum(fn (Keranjang $r) => $r->lineSubtotal());

            return response()->json([
                'subtotal' => $keranjang->lineSubtotal(),
                'subtotal_formatted' => 'Rp'.number_format($keranjang->lineSubtotal(), 0, ',', '.'),
                'total' => $grandTotal,
                'total_formatted' => 'Rp'.number_format($grandTotal, 0, ',', '.'),
            ]);
        }

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function destroy(Keranjang $keranjang): RedirectResponse
    {
        abort_unless($keranjang->user_id === Auth::id(), 403);

        $keranjang->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }
}
