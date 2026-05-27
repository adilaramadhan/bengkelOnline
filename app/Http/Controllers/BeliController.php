<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\RedirectResponse;

class BeliController extends Controller
{
    /**
     * Pintasan "Beli" dari katalog: tamu → login; pelanggan → halaman detail produk.
     */
    public function __invoke(Produk $produk): RedirectResponse
    {
        if ($produk->stok < 1) {
            return redirect()->route('katalog')->with('error', 'Stok produk habis.');
        }

        if (! auth()->check()) {
            return redirect()
                ->guest(route('login'))
                ->with('warning', 'Silakan masuk untuk melanjutkan pembelian.');
        }

        if (! auth()->user()->isCustomer()) {
            return redirect()
                ->back()
                ->with('warning', 'Akun admin tidak dapat melakukan checkout pembelian. Silakan gunakan akun pelanggan.');
        }

        return redirect()->route('produk.show', ['produk' => $produk]);
    }
}
