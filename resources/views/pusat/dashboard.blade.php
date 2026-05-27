@extends('layouts.bengkel')

@section('title', 'Dashboard Admin Pusat — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h1 class="h2 fw-bold text-white mb-1">Dashboard Admin Pusat</h1>
            <p class="text-muted-bp mb-0">Ringkasan dan akses manajemen pusat.</p>
        </div>
    </div>

    <div class="row g-3 mb-5">
        <div class="col-6 col-xl-3">
            <div class="card card-bengkel p-4 h-100">
                <p class="text-muted-bp small mb-1">Admin cabang</p>
                <p class="display-6 fw-bold text-white mb-0">{{ $countAdminCabang }}</p>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card card-bengkel p-4 h-100">
                <p class="text-muted-bp small mb-1">Kategori</p>
                <p class="display-6 fw-bold text-white mb-0">{{ $countKategori }}</p>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card card-bengkel p-4 h-100">
                <p class="text-muted-bp small mb-1">Brand</p>
                <p class="display-6 fw-bold text-white mb-0">{{ $countBrand }}</p>
            </div>
        </div>
        <div class="col-6 col-xl-3">
            <div class="card card-bengkel p-4 h-100">
                <p class="text-muted-bp small mb-1">Total transaksi</p>
                <p class="display-6 fw-bold text-white mb-0">{{ $countPembelian }}</p>
            </div>
        </div>
    </div>

    <h2 class="h5 fw-bold text-white mb-4">Manajemen pusat</h2>
    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('pusat.admin-cabang.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-people-fill text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Tambah admin baru</h3>
                    <p class="text-muted-bp small mb-0">Kelola akun admin cabang (role ADM_CAB).</p>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('pusat.kategori.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-tags-fill text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Input kategori</h3>
                    <p class="text-muted-bp small mb-0">Tambah / edit daftar kategori produk.</p>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('pusat.brand.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-award-fill text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Input brand</h3>
                    <p class="text-muted-bp small mb-0">Atur brand yang dipakai di produk.</p>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('pusat.laporan-pembelian.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-journal-text text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Semua transaksi</h3>
                    <p class="text-muted-bp small mb-0">Pantau pembelian dari semua cabang.</p>
                </div>
            </a>
        </div>
    </div>
<style>.hover-lift{transition:transform .2s}.hover-lift:hover{transform:translateY(-3px)}</style>
@endsection
