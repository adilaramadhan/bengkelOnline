<?php

namespace App\Http\Controllers\Pusat;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BrandController extends Controller
{
    public function index(Request $request): View
    {
        $q = $request->string('q')->trim()->toString();

        $brands = Brand::query()
            ->when($q !== '', fn ($b) => $b->where('nama_brand', 'like', '%'.$q.'%'))
            ->orderBy('nama_brand')
            ->paginate(15)
            ->withQueryString();

        return view('pusat.brand.index', compact('brands', 'q'));
    }

    public function create(): RedirectResponse
    {
        return redirect()->route('pusat.brand.index');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_brand' => ['required', 'string', 'max:255'],
        ]);

        Brand::create($data);

        return redirect()->route('pusat.brand.index')->with('success', 'Brand ditambahkan.');
    }

    public function edit(Brand $brand): View
    {
        return view('pusat.brand.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand): RedirectResponse
    {
        $data = $request->validate([
            'nama_brand' => ['required', 'string', 'max:255'],
        ]);

        $brand->update($data);

        return redirect()->route('pusat.brand.index')->with('success', 'Brand diperbarui.');
    }

    public function destroy(Brand $brand): RedirectResponse
    {
        if ($brand->produks()->exists()) {
            return back()->with('error', 'Brand masih dipakai produk.');
        }

        $brand->delete();

        return redirect()->route('pusat.brand.index')->with('success', 'Brand dihapus.');
    }
}
