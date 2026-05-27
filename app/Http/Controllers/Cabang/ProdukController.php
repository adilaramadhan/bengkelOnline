<?php

namespace App\Http\Controllers\Cabang;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProdukController extends Controller
{
    public function index(): View
    {
        $produks = Produk::query()->with(['kategori', 'brand'])->orderBy('created_at', 'desc')->paginate(15);

        return view('cabang.produk.index', compact('produks'));
    }

    public function create(): View
    {
        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();
        $brands = Brand::query()->orderBy('nama_brand')->get();

        return view('cabang.produk.create', compact('kategoris', 'brands'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kode_produk' => ['required', 'string', 'max:50', 'unique:produk,kode_produk'],
            'nama_produk' => ['required', 'string', 'max:255'],
            'tipe_kendaraan' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'brand_id' => ['required', 'exists:brand,id'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        Produk::create($data);

        return redirect()->route('cabang.produk.index')->with('success', 'Produk ditambahkan.');
    }

    public function edit(Produk $produk): View
    {
        $kategoris = Kategori::query()->orderBy('nama_kategori')->get();
        $brands = Brand::query()->orderBy('nama_brand')->get();

        return view('cabang.produk.edit', compact('produk', 'kategoris', 'brands'));
    }

    public function update(Request $request, Produk $produk): RedirectResponse
    {
        $data = $request->validate([
            'nama_produk' => ['required', 'string', 'max:255'],
            'tipe_kendaraan' => ['required', 'string', 'max:255'],
            'kategori_id' => ['required', 'exists:kategori,id'],
            'brand_id' => ['required', 'exists:brand,id'],
            'harga' => ['required', 'integer', 'min:0'],
            'stok' => ['required', 'integer', 'min:0'],
            'gambar' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('produk', 'public');
        }

        $produk->update($data);

        return redirect()->route('cabang.produk.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Produk $produk): RedirectResponse
    {
        if ($produk->pembelians()->exists()) {
            return back()->with('error', 'Produk memiliki riwayat pembelian.');
        }

        if ($produk->gambar) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('cabang.produk.index')->with('success', 'Produk dihapus.');
    }
}
