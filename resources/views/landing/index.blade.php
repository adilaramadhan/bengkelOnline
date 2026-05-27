@extends('layouts.bengkel')

@section('title', 'Beranda — '.config('app.name'))

@section('content')
    <div class="card card-bengkel-hero border-0 overflow-hidden mb-5">
        <div class="row g-0 align-items-stretch">
            <div class="col-lg-7 p-4 p-lg-5">
                <span class="badge-bp-blue small d-inline-block mb-3">Promo sparepart</span>
                <h1 class="display-5 fw-bold text-white mb-3">
                    Suku cadang motor &amp; mobil <span class="text-info">siap kirim</span>
                </h1>
                <p class="text-muted-bp lead fs-6 mb-4">
                    Oli, filter, kampas rem, aki, dan suku cadang lain dengan harga kompetitif. Transaksi transparan — pesan setelah masuk sebagai pelanggan.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('katalog') }}" class="btn btn-bp-orange btn-lg">
                        <i class="bi bi-grid-3x3-gap me-2"></i>Jelajahi katalog
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-bp-outline-blue btn-lg">Daftar gratis</a>
                </div>
            </div>
            <div class="col-lg-5 p-4 p-lg-5 d-flex align-items-center hero-side-pane">
                <div class="card hero-info-card w-100 rounded-4 p-4 text-center">
                    <i class="bi bi-speedometer2 text-info display-4 mb-3"></i>
                    <p class="text-muted-bp mb-0 small">Performa mesin terjaga dengan suku cadang berkualitas.</p>
                </div>
            </div>
        </div>
    </div>

    <h2 class="h4 fw-bold text-white mb-4">Kategori populer</h2>
    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <a href="{{ route('katalog', ['jenis' => 'motor']) }}" class="text-decoration-none">
                <div class="card card-bengkel h-100 p-4 hover-lift">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div>
                            <div class="text-info fs-2 mb-2"><i class="bi bi-scooter"></i></div>
                            <h3 class="h5 text-white mb-2">Motor</h3>
                            <p class="text-muted-bp small mb-0">Oli, filter, kampas, ban motor · {{ $motorCount }} produk</p>
                        </div>
                        <i class="bi bi-arrow-right text-secondary fs-4"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-md-6">
            <a href="{{ route('katalog', ['jenis' => 'mobil']) }}" class="text-decoration-none">
                <div class="card card-bengkel h-100 p-4 hover-lift">
                    <div class="d-flex align-items-start justify-content-between gap-3">
                        <div>
                            <div class="text-info fs-2 mb-2"><i class="bi bi-car-front"></i></div>
                            <h3 class="h5 text-white mb-2">Mobil</h3>
                            <p class="text-muted-bp small mb-0">Oli mesin, kampas rem, aki · {{ $mobilCount }} produk</p>
                        </div>
                        <i class="bi bi-arrow-right text-secondary fs-4"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <h2 class="h4 fw-bold text-white mb-0">Produk unggulan</h2>
        <a href="{{ route('katalog') }}" class="btn btn-link text-info text-decoration-none">Lihat semua <i class="bi bi-arrow-right"></i></a>
    </div>
    <div class="row g-4">
        @foreach ($produks as $produk)
            <div class="col-sm-6 col-lg-3">
                <div class="card card-bengkel h-100 overflow-hidden">
                    <div class="ratio ratio-4x3 bg-black bg-opacity-25">
                        @if ($produk->gambar)
                            <img src="{{ asset('storage/'.$produk->gambar) }}" alt="" class="object-fit-cover w-100 h-100">
                        @else
                            <div class="d-flex align-items-center justify-content-center text-secondary"><i class="bi bi-image fs-1"></i></div>
                        @endif
                    </div>
                    <div class="card-body d-flex flex-column">
                        <code class="small text-secondary">{{ $produk->kode_produk }}</code>
                        <h3 class="h6 text-white mt-1">{{ $produk->nama_produk }}</h3>
                        <p class="small text-muted-bp mb-2">{{ $produk->brand?->nama_brand }} · {{ $produk->tipe_kendaraan }}</p>
                        <p class="fw-bold text-info mb-2">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>
                        @if ($produk->stok > 0)
                            <span class="badge bg-success bg-opacity-25 text-success small">Stok {{ $produk->stok }}</span>
                        @else
                            <span class="badge bg-secondary small">Habis</span>
                        @endif
                        <div class="mt-3 d-grid gap-2">
                            <a href="{{ route('produk.show', $produk) }}" class="btn btn-bp-outline-blue btn-sm">Detail produk</a>
                            <a href="{{ route('beli', $produk) }}" class="btn btn-bp-orange btn-sm">Beli</a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
<style>.hover-lift{transition:transform .2s}.hover-lift:hover{transform:translateY(-2px)}</style>
@endsection
