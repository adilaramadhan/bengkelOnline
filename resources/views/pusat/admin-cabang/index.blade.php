@extends('layouts.bengkel')

@section('title', 'Tambah admin baru — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h2 fw-bold text-white mb-0">Tambah admin baru</h1>
        <a href="{{ route('pusat.dashboard') }}" class="btn btn-bp-outline-blue btn-sm">Kembali</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h2 class="h6 text-white mb-4">Form admin cabang</h2>
                    <form method="POST" action="{{ route('pusat.admin-cabang.store') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label text-muted-bp small">Nama</label>
                            <input type="text" name="nama" value="{{ old('nama') }}" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama tampilan">
                            @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted-bp small">Email</label>
                            <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required>
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted-bp small">Username</label>
                            <input type="text" name="username" value="{{ old('username') }}" class="form-control @error('username') is-invalid @enderror" required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted-bp small">Password</label>
                            <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-4">
                            <label class="form-label text-muted-bp small">Konfirmasi password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-bp-orange w-100">Simpan admin</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                        <h2 class="h6 text-white mb-0">Daftar admin cabang</h2>
                        <form method="GET" action="{{ route('pusat.admin-cabang.index') }}" class="d-flex gap-2" style="max-width: 20rem;">
                            <input type="search" name="q" value="{{ $q ?? '' }}" class="form-control form-control-sm" placeholder="Cari nama, email, username...">
                            <button type="submit" class="btn btn-bp-orange btn-sm">Filter</button>
                        </form>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th>Username</th>
                                    <th>Dibuat</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($admins as $admin)
                                    <tr>
                                        <td class="text-white">{{ $admin->displayName() }}</td>
                                        <td>{{ $admin->email }}</td>
                                        <td><code class="text-info">{{ $admin->username }}</code></td>
                                        <td class="text-nowrap text-muted-bp">{{ $admin->created_at?->format('Y-m-d H:i:s') }}</td>
                                        <td class="text-end text-nowrap">
                                            <a href="{{ route('pusat.admin-cabang.edit', $admin) }}" class="btn btn-sm btn-bp-outline-blue">Edit</a>
                                            <form class="d-inline" method="POST" action="{{ route('pusat.admin-cabang.destroy', $admin) }}" onsubmit="return confirm('Hapus admin ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-secondary py-5">Belum ada admin cabang.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">{{ $admins->links() }}</div>
                </div>
            </div>
        </div>
    </div>
@endsection
