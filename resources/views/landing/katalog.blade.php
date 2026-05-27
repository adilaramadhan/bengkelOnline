@extends('layouts.bengkel')

@section('title', 'Katalog — '.config('app.name'))

@section('content')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold text-white mb-1">Katalog produk</h1>
            <p class="text-muted-bp mb-0">Cari suku cadang motor &amp; mobil.</p>
            @if (request('jenis'))
                <p class="small text-info mb-0 mt-2">Filter: <strong>{{ request('jenis') === 'motor' ? 'Motor' : 'Mobil' }}</strong>
                    <a href="{{ route('katalog', array_filter(['q' => request('q')])) }}" class="text-decoration-none ms-2">Hapus filter</a>
                </p>
            @endif
        </div>
        <form method="GET" action="{{ route('katalog') }}" class="d-flex gap-2" style="max-width: 22rem;">
            @if (request('jenis'))
                <input type="hidden" name="jenis" value="{{ request('jenis') }}">
            @endif
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama, kode...">
            <button class="btn btn-bp-orange" type="submit"><i class="bi bi-search"></i></button>
        </form>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('katalog', array_filter(['q' => request('q'), 'jenis' => 'motor'])) }}" class="btn btn-sm {{ request('jenis') === 'motor' ? 'btn-bp-orange' : 'btn-bp-outline-blue' }}">Motor</a>
        <a href="{{ route('katalog', array_filter(['q' => request('q'), 'jenis' => 'mobil'])) }}" class="btn btn-sm {{ request('jenis') === 'mobil' ? 'btn-bp-orange' : 'btn-bp-outline-blue' }}">Mobil</a>
    </div>

    <div class="row g-4">
        @forelse ($produks as $produk)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card card-bengkel h-100 overflow-hidden d-flex flex-column">
                    <div class="ratio ratio-4x3 bg-black bg-opacity-25">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/'.$produk->gambar) }}" alt="" class="object-fit-cover w-100 h-100">
                        @else
                            <div class="d-flex align-items-center justify-content-center text-secondary"><i class="bi bi-image fs-1"></i></div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <code class="small text-secondary">{{ $produk->kode_produk }}</code>
                        <h2 class="h6 text-white mt-1">{{ $produk->nama_produk }}</h2>
                        <p class="small text-muted-bp mb-2">{{ $produk->kategori?->nama_kategori }} · {{ $produk->brand?->nama_brand }}</p>
                        <p class="fw-bold text-info mb-2">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                        @if ($produk->stok > 0)
                            <span class="badge bg-success bg-opacity-25 text-success small">Stok {{ $produk->stok }}</span>
                        @else
                            <span class="badge bg-secondary small">Habis</span>
                        @endif
                        <div class="mt-auto pt-3 d-grid gap-2">
                            <a href="{{ route('produk.show', $produk) }}" class="btn btn-bp-outline-blue btn-sm">Detail produk</a>
                            <a href="{{ route('beli', $produk) }}" class="btn btn-bp-orange btn-sm">Beli</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-muted-bp">Tidak ada produk ditemukan.</p>
        @endforelse
    </div>
    <div class="mt-4 d-flex justify-content-center">
        {{ $produks->links() }}
    </div>
@endsection
