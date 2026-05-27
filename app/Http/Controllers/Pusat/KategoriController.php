<?php

namespace App\Http\Controllers\Pusat;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class KategoriController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $kategoris = Kategori::query()
            ->when($q !== '', fn ($b) => $b->where('nama_kategori', 'like', '%'.$q.'%'))
            ->orderBy('nama_kategori')
            ->paginate(15)
            ->withQueryString();

        return view('pusat.kategori.index', compact('kategoris', 'q'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('pusat.kategori.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255'],
        ]);

        Kategori::create($data);

        return redirect()->route('pusat.kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function edit(Kategori $kategori): View
    {
        return view('pusat.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, Kategori $kategori): RedirectResponse
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:255'],
        ]);

        $kategori->update($data);

        return redirect()->route('pusat.kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(Kategori $kategori): RedirectResponse
    {
        if ($kategori->produks()->exists()) {
            return back()->with('error', 'Kategori masih dipakai produk.');
        }

        $kategori->delete();

        return redirect()->route('pusat.kategori.index')->with('success', 'Kategori dihapus.');
    }
}
