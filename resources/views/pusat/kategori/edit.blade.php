@extends('layouts.bengkel')

@section('title', 'Edit Kategori — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Edit Kategori</h1>
    <div class="card border-0 shadow-sm" style="max-width: 32rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('pusat.kategori.update', $kategori) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}" class="form-control @error('nama_kategori') is-invalid @enderror" required>
                    @error('nama_kategori')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('pusat.kategori.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
