@extends('layouts.bengkel')

@section('title', 'Input brand — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h2 fw-bold text-white mb-0">Input brand</h1>
        <a href="{{ route('pusat.dashboard') }}" class="btn btn-bp-outline-blue btn-sm">Kembali</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('pusat.brand.store') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label text-muted-bp small">Nama brand</label>
                            <input type="text" name="nama_brand" value="{{ old('nama_brand') }}" class="form-control @error('nama_brand') is-invalid @enderror" required>
                            @error('nama_brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-bp-orange w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                        <h2 class="h6 text-white mb-0">Daftar brand</h2>
                        <form method="GET" action="{{ route('pusat.brand.index') }}" class="d-flex gap-2" style="max-width: 18rem;">
                            <input type="search" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm" placeholder="Filter nama...">
                            <button type="submit" class="btn btn-bp-orange btn-sm">Filter</button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:4rem;">No</th>
                                    <th>Nama</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($brands as $brand)
                                    <tr>
                                        <td>{{ ($brands->currentPage() - 1) * $brands->perPage() + $loop->iteration }}</td>
                                        <td class="text-white">{{ $brand->nama_brand }}</td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('pusat.brand.edit', $brand) }}" class="btn btn-sm btn-bp-outline-blue">Edit</a>
                                            <form class="d-inline" method="POST" action="{{ route('pusat.brand.destroy', $brand) }}" onsubmit="return confirm('Hapus brand?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="3" class="text-center text-secondary py-5">Belum ada brand.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $brands->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
