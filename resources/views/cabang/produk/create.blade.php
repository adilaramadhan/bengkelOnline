@extends('layouts.bengkel')

@section('title', 'Tambah Produk — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4 text-white">Tambah Produk</h1>
    <div class="card border-0 shadow-sm" style="max-width: 48rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('cabang.produk.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Kode Produk</label>
                        <input type="text" name="kode_produk" value="{{ old('kode_produk') }}" class="form-control @error('kode_produk') is-invalid @enderror" required>
                        @error('kode_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" class="form-control @error('nama_produk') is-invalid @enderror" required>
                        @error('nama_produk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Tipe Kendaraan</label>
                        <input type="text" name="tipe_kendaraan" value="{{ old('tipe_kendaraan') }}" class="form-control @error('tipe_kendaraan') is-invalid @enderror" required>
                        @error('tipe_kendaraan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <select name="kategori_id" class="form-select @error('kategori_id') is-invalid @enderror" required>
                            <option value="">— Pilih —</option>
                            @foreach ($kategoris as $k)
                                <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Brand</label>
                        <select name="brand_id" class="form-select @error('brand_id') is-invalid @enderror" required>
                            <option value="">— Pilih —</option>
                            @foreach ($brands as $b)
                                <option value="{{ $b->id }}" @selected(old('brand_id') == $b->id)>{{ $b->nama_brand }}</option>
                            @endforeach
                        </select>
                        @error('brand_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" value="{{ old('harga') }}" min="0" class="form-control @error('harga') is-invalid @enderror" required>
                        @error('harga')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" value="{{ old('stok', 0) }}" min="0" class="form-control @error('stok') is-invalid @enderror" required>
                        @error('stok')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label">Gambar (opsional)</label>
                        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
                        @error('gambar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('cabang.produk.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
