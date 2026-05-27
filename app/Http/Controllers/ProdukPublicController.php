<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\View\View;

class ProdukPublicController extends Controller
{
    public function show(Produk $produk): View
    {
        $produk->load(['kategori', 'brand']);

        return view('produk.show', compact('produk'));
    }
}
