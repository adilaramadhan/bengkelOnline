@extends('layouts.bengkel')

@section('title', 'Dashboard Admin — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold text-white mb-1">Dashboard Admin</h1>
            <p class="text-muted-bp mb-0">Kelola produk dan konfirmasi pembayaran.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('cabang.produk.index') }}" class="btn btn-bp-outline-blue">Kelola produk</a>
            <a href="{{ route('cabang.konfirmasi-pembelian.index') }}" class="btn btn-bp-orange">Pembelian</a>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-md-6">
            <div class="card card-bengkel p-4 h-100">
                <p class="text-muted-bp small mb-1">Total produk</p>
                <p class="display-5 fw-bold text-white mb-0">{{ $countProduk }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-bengkel p-4 h-100 border-warning border-opacity-50" style="box-shadow: inset 0 0 0 1px rgba(234,179,8,.35);">
                <p class="text-muted-bp small mb-1">Pembelian pending</p>
                <p class="display-5 fw-bold text-warning mb-0">{{ $pendingPembelian }}</p>
            </div>
        </div>
    </div>

    <h2 class="h5 fw-bold text-white mb-4">Menu cepat</h2>
    <div class="row g-4">
        <div class="col-md-4">
            <a href="{{ route('cabang.produk.create') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-plus-circle text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Input produk</h3>
                    <p class="text-muted-bp small mb-0">Tambah sparepart baru beserta gambar.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('cabang.produk.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-pencil-square text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Kelola produk</h3>
                    <p class="text-muted-bp small mb-0">Edit stok, harga, dan foto produk.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4">
            <a href="{{ route('cabang.konfirmasi-pembelian.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-credit-card text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Konfirmasi pembayaran</h3>
                    <p class="text-muted-bp small mb-0">Setujui atau tolak pesanan pending.</p>
                </div>
            </a>
        </div>
    </div>
<style>.hover-lift{transition:transform .2s}.hover-lift:hover{transform:translateY(-3px)}</style>
@endsection
