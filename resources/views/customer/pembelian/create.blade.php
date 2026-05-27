@extends('layouts.bengkel')

@section('title', 'Buat Pesanan — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-1">Pesan Produk</h1>
    <p class="text-secondary small mb-4">{{ $produk->nama_produk }} — Rp{{ number_format($produk->harga, 0, ',', '.') }} / unit · Stok {{ $produk->stok }}</p>

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm" style="max-width: 28rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('customer.pembelian.store') }}">
                @csrf
                <input type="hidden" name="kode_produk" value="{{ $produk->kode_produk }}">
                <div class="mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" name="jumlah" value="{{ old('jumlah', 1) }}" min="1" max="{{ $produk->stok }}" class="form-control @error('jumlah') is-invalid @enderror" required>
                    @error('jumlah')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @error('kode_produk')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Kirim Pesanan</button>
                    <a href="{{ route('customer.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
