<?php

namespace App\Http\Controllers\Pusat;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Kategori;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('pusat.dashboard', [
            'countAdminCabang' => User::query()->where('role', 'ADM_CAB')->count(),
            'countKategori' => Kategori::query()->count(),
            'countBrand' => Brand::query()->count(),
            'countPembelian' => (int) (DB::table('pembelian')->selectRaw('count(distinct pesanan_id) as c')->value('c') ?? 0),
        ]);
    }
}
