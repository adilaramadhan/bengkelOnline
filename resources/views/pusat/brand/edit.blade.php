@extends('layouts.bengkel')

@section('title', 'Edit Brand — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-4">Edit Brand</h1>
    <div class="card border-0 shadow-sm" style="max-width: 32rem;">
        <div class="card-body">
            <form method="POST" action="{{ route('pusat.brand.update', $brand) }}">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label">Nama Brand</label>
                    <input type="text" name="nama_brand" value="{{ old('nama_brand', $brand->nama_brand) }}" class="form-control @error('nama_brand') is-invalid @enderror" required>
                    @error('nama_brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Perbarui</button>
                    <a href="{{ route('pusat.brand.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
