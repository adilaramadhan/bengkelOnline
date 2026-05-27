<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $motorCount = Produk::query()->whereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%motor%'])->count();
        $mobilCount = Produk::query()
            ->where(function ($q) {
                $q->whereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%mobil%'])
                    ->orWhereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%mpv%'])
                    ->orWhereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%suv%']);
            })
            ->count();

        $produks = Produk::query()->with(['kategori', 'brand'])->orderByDesc('stok')->take(8)->get();

        return view('landing.index', compact('motorCount', 'mobilCount', 'produks'));
    }

    public function katalog(Request $request): View
    {
        $query = Produk::query()->with(['kategori', 'brand'])->orderBy('nama_produk');

        if ($request->filled('q')) {
            $q = $request->string('q');
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_produk', 'like', '%'.$q.'%')
                    ->orWhere('kode_produk', 'like', '%'.$q.'%')
                    ->orWhere('tipe_kendaraan', 'like', '%'.$q.'%');
            });
        }

        if ($request->query('jenis') === 'motor') {
            $query->whereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%motor%']);
        }
        if ($request->query('jenis') === 'mobil') {
            $query->where(function ($sub) {
                $sub->whereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%mobil%'])
                    ->orWhereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%mpv%'])
                    ->orWhereRaw('LOWER(tipe_kendaraan) LIKE ?', ['%suv%']);
            });
        }

        $produks = $query->paginate(12)->withQueryString();

        return view('landing.katalog', compact('produks'));
    }
}
