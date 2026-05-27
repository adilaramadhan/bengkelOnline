@extends('layouts.bengkel')

@section('title', 'Laporan Pembelian — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-1">Laporan Pembelian</h1>
    <p class="text-secondary small mb-4">Semua cabang / seluruh transaksi.</p>

    <form method="GET" class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row g-3 align-items-end">
                <div class="col-sm-4 col-md-3">
                    <label class="form-label small mb-0">Dari tanggal</label>
                    <input type="date" name="from" value="{{ $from }}" class="form-control">
                </div>
                <div class="col-sm-4 col-md-3">
                    <label class="form-label small mb-0">Sampai tanggal</label>
                    <input type="date" name="to" value="{{ $to }}" class="form-control">
                </div>
                <div class="col-sm-4 col-md-3">
                    <label class="form-label small mb-0">Status</label>
                    <select name="status" class="form-select">
                        <option value="semua" {{ ($status ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua</option>
                        <option value="pending" {{ ($status ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="diproses" {{ ($status ?? '') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                        <option value="dikirim" {{ ($status ?? '') === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                        <option value="selesai" {{ ($status ?? '') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="rejected" {{ ($status ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>
                </div>
                <div class="col-sm-12 col-md-auto d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('pusat.laporan-pembelian.index') }}" class="btn btn-outline-secondary">Reset</a>
                    <a href="{{ route('pusat.laporan-pembelian.export', request()->query()) }}" class="btn btn-success">Export to Excel</a>
                </div>
            </div>
        </div>
    </form>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Pelanggan</th>
                        <th>Produk</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembelians as $row)
                        <tr>
                            <td class="text-nowrap">{{ $row->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                            <td>{{ $row->user?->username }}</td>
                            <td>{{ $row->produk?->nama_produk }} ({{ $row->kode_produk }})</td>
                            <td>{{ $row->jumlah }}</td>
                            <td>Rp{{ number_format($row->total_bayar, 0, ',', '.') }}</td>
                            <td>@include('partials.status-pembelian-badge', ['status' => $row->status])</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-5">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $pembelians->links() }}</div>
@endsection
