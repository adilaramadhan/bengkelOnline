@extends('layouts.bengkel')

@section('title', 'Katalog Produk — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-1">Katalog Produk</h1>
    <p class="text-secondary small mb-4">Hanya menampilkan produk dengan stok &gt; 0.</p>

    <div class="row g-4">
        @forelse ($produks as $produk)
            <div class="col-sm-6 col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="ratio ratio-16x9 bg-body-secondary">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/'.$produk->gambar) }}" alt="" class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="d-flex align-items-center justify-content-center text-secondary small">Tanpa gambar</div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <code class="small text-secondary">{{ $produk->kode_produk }}</code>
                        <h3 class="h6 mt-1">{{ $produk->nama_produk }}</h3>
                        <p class="small text-secondary mb-1">{{ $produk->kategori?->nama_kategori }} · {{ $produk->brand?->nama_brand }}</p>
                        <p class="small text-muted mb-2">{{ $produk->tipe_kendaraan }}</p>
                        <p class="h5 text-primary mb-1">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                        <p class="small text-secondary mb-3">Stok: {{ $produk->stok }}</p>
                        <a href="{{ route('beli', $produk) }}" class="btn btn-bp-orange mt-auto">Beli</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-secondary">Tidak ada produk tersedia.</p>
        @endforelse
    </div>
    <div class="mt-4">{{ $produks->links() }}</div>
@endsection
