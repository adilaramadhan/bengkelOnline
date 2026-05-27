@extends('layouts.bengkel')

@section('title', $produk->nama_produk.' — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-end gap-3 mb-4">
        <a href="{{ route('katalog') }}" class="btn btn-bp-outline-blue btn-sm">Kembali</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card card-bengkel overflow-hidden">
                <div class="ratio ratio-4x3 bg-black bg-opacity-25">
                    @if ($produk->gambar)
                        <img src="{{ asset('storage/'.$produk->gambar) }}" alt="" class="object-fit-cover w-100 h-100">
                    @else
                        <div class="d-flex align-items-center justify-content-center text-secondary"><i class="bi bi-image display-4"></i></div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card card-bengkel p-4 p-lg-5">
                <p class="text-muted-bp small mb-1">{{ $produk->kategori?->nama_kategori ?? '—' }}</p>
                <h1 class="h2 fw-bold text-white mb-2">{{ $produk->nama_produk }}</h1>
                <p class="text-muted-bp small mb-4">Kode: <code class="text-info">{{ $produk->kode_produk }}</code> · {{ $produk->brand?->nama_brand }} · {{ $produk->tipe_kendaraan }}</p>

                <p class="text-muted-bp small text-uppercase mb-1">Stok tersedia</p>
                <p class="h4 text-white mb-3">{{ $produk->stok > 0 ? $produk->stok.' unit' : 'Habis' }}</p>
                <p class="text-muted-bp small text-uppercase mb-1">Harga</p>
                <p class="h3 text-info fw-bold mb-4">Rp{{ number_format($produk->harga, 0, ',', '.') }}</p>

                @auth
                    @if (auth()->user()->isCustomer())
                        @if ($produk->stok > 0)
                            <form method="POST" action="{{ route('customer.keranjang.store') }}">
                                @csrf
                                <input type="hidden" name="kode_produk" value="{{ $produk->kode_produk }}">
                                <label class="form-label text-muted-bp small">Jumlah</label>
                                <input type="number" name="jumlah" value="1" min="1" max="{{ $produk->stok }}" class="form-control mb-3" style="max-width: 8rem;">
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-bp-orange">Tambah ke keranjang</button>
                                    <a href="{{ route('customer.keranjang.index') }}" class="btn btn-bp-outline-blue">Lanjut ke keranjang</a>
                                </div>
                            </form>
                        @else
                            <p class="text-warning small">Stok habis — tidak dapat ditambahkan ke keranjang.</p>
                        @endif
                    @else
                        <p class="text-muted-bp small">Akun admin tidak dapat berbelanja dari halaman ini.</p>
                    @endif
                @else
                    <p class="text-muted-bp small mb-3">Masuk sebagai pelanggan untuk menambahkan produk ke keranjang.</p>
                    <div class="d-grid gap-2">
                        <a href="{{ route('login.untuk-beli', $produk) }}" class="btn btn-bp-orange">Tambah ke keranjang</a>
                        <a href="{{ route('login.untuk-keranjang') }}" class="btn btn-bp-outline-blue">Lanjut ke keranjang</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
@endsection
