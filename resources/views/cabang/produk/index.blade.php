@extends('layouts.bengkel')

@section('title', 'Produk — '.config('app.name'))

@section('content')
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-white">Produk Sparepart</h1>
            <p class="text-muted-bp small mb-0">CRUD produk otomotif.</p>
        </div>
        <a href="{{ route('cabang.produk.create') }}" class="btn btn-bp-orange">Tambah</a>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Gambar</th>
                        <th>Kode</th>
                        <th>Nama</th>
                        <th>Kategori</th>
                        <th>Brand</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($produks as $produk)
                        <tr>
                            <td>
                                @if ($produk->gambar)
                                    <img src="{{ asset('storage/'.$produk->gambar) }}" alt="" class="rounded" style="width:3rem;height:3rem;object-fit:cover;">
                                @else
                                    <span class="text-secondary">—</span>
                                @endif
                            </td>
                            <td><code>{{ $produk->kode_produk }}</code></td>
                            <td>{{ $produk->nama_produk }}</td>
                            <td>{{ $produk->kategori?->nama_kategori }}</td>
                            <td>{{ $produk->brand?->nama_brand }}</td>
                            <td>Rp{{ number_format($produk->harga, 0, ',', '.') }}</td>
                            <td>{{ $produk->stok }}</td>
                            <td class="text-end text-nowrap">
                                <a href="{{ route('cabang.produk.edit', $produk) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form class="d-inline" method="POST" action="{{ route('cabang.produk.destroy', $produk) }}" onsubmit="return confirm('Hapus produk?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-secondary py-5">Belum ada produk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $produks->links() }}</div>
@endsection
