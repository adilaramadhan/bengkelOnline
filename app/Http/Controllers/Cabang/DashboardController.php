<?php

namespace App\Http\Controllers\Cabang;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use App\Models\Produk;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('cabang.dashboard', [
            'countProduk' => Produk::query()->count(),
            'pendingPembelian' => (int) (Pembelian::query()
                ->where('status', 'pending')
                ->selectRaw('count(distinct pesanan_id) as c')
                ->value('c') ?? 0),
        ]);
    }
}
