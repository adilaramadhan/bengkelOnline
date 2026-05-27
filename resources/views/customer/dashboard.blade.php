@extends('layouts.bengkel')

@section('title', 'Dashboard — '.config('app.name'))

@section('content')
    <h1 class="h2 fw-bold text-white mb-4">Dashboard</h1>

    <div class="row g-3 mb-5">
        <div class="col-md-4">
            <div class="card card-bengkel p-4 h-100">
                <p class="text-muted-bp small mb-1">Total transaksi</p>
                <p class="display-6 fw-bold text-white mb-0">{{ $totalTransaksi }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-bengkel p-4 h-100 border-warning border-opacity-50" style="box-shadow: inset 0 0 0 1px rgba(234,179,8,.35);">
                <p class="text-muted-bp small mb-1">Menunggu konfirmasi</p>
                <p class="display-6 fw-bold text-warning mb-0">{{ $menunggu }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-bengkel p-4 h-100 d-flex flex-column">
                <p class="text-muted-bp small mb-1">Keranjang</p>
                @if ($cartLines > 0)
                    <p class="h4 text-white mb-1">{{ $cartLines }} item</p>
                    <p class="text-info fw-semibold mb-3">Rp{{ number_format($cartTotal, 0, ',', '.') }}</p>
                    <a href="{{ route('customer.keranjang.index') }}" class="btn btn-bp-outline-blue btn-sm mt-auto align-self-start">Buka ke keranjang</a>
                @else
                    <p class="text-muted-bp small mb-3">Belum ada barang di keranjang.</p>
                    <a href="{{ route('katalog') }}" class="btn btn-bp-outline-blue btn-sm mt-auto align-self-start">Buka katalog</a>
                @endif
            </div>
        </div>
    </div>

    <h2 class="h5 fw-bold text-white mb-4">Menu cepat</h2>
    <div class="row g-4">
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('katalog') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-grid-3x3-gap text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Daftar produk</h3>
                    <p class="text-muted-bp small mb-0">Filter kategori, brand, tipe kendaraan.</p>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('customer.keranjang.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-receipt text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Entri pembelian</h3>
                    <p class="text-muted-bp small mb-0">Checkout dari keranjang (pilih item lalu lanjut).</p>
                </div>
            </a>
        </div>
        <div class="col-md-6 col-xl-3">
            <a href="{{ route('customer.pembelian.index') }}" class="text-decoration-none">
                <div class="card card-bengkel p-4 h-100 hover-lift">
                    <i class="bi bi-clock-history text-info fs-2 mb-3 d-block"></i>
                    <h3 class="h6 text-white">Riwayat transaksi</h3>
                    <p class="text-muted-bp small mb-0">Status: pending / diproses / selesai / rejected.</p>
                </div>
            </a>
        </div>
    </div>

    @if ($recent->isNotEmpty())
        <h2 class="h5 fw-bold text-white mt-5 mb-3">Terbaru</h2>
        <div class="card card-bengkel">
            <div class="table-responsive mb-0">
                <table class="table table-hover align-middle mb-0 small">
                    <thead><tr><th>Tanggal</th><th>Ringkasan</th><th>Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @foreach ($recent as $row)
                            <tr>
                                <td class="text-white">{{ $row->tanggal_transaksi?->format('d/m/Y') }}</td>
                                <td class="text-white">
                                    <span class="fw-semibold">{{ $row->items->count() }} produk</span>
                                    <span class="text-muted-bp d-block small">{{ $row->items->first()?->produk?->nama_produk }}@if ($row->items->count() > 1) …@endif</span>
                                </td>
                                <td class="text-white">Rp{{ number_format($row->total_bayar, 0, ',', '.') }}</td>
                                <td>@include('partials.status-pembelian-badge', ['status' => $row->status])</td>
                                <td><a href="{{ route('customer.pesanan.show', $row->pesanan_id) }}" class="btn btn-sm btn-bp-outline-blue">Detail</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
<style>.hover-lift{transition:transform .2s}.hover-lift:hover{transform:translateY(-3px)}</style>
@endsection
