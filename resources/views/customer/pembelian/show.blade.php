@extends('layouts.bengkel')

@section('title', 'Detail pesanan — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-white">Detail pesanan</h1>
            <p class="text-muted-bp small mb-0">ID <code class="text-info">{{ $pesananId }}</code> · {{ $tanggal?->format('d/m/Y H:i') }}</p>
        </div>
        <a href="{{ route('customer.pembelian.index') }}" class="btn btn-bp-outline-blue btn-sm">Kembali</a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="table-responsive mb-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lines as $line)
                                @php $p = $line->produk; @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-white">{{ $p?->nama_produk }}</div>
                                        <div class="small text-muted-bp">{{ $p?->kode_produk }} @ Rp{{ number_format($p?->harga ?? 0, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="text-center text-white">{{ $line->jumlah }}</td>
                                    <td class="text-end text-nowrap text-white">Rp{{ number_format($line->total_bayar, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-bengkel p-4">
                <h2 class="h6 text-white mb-3">Ringkasan</h2>
                <p class="text-muted-bp small mb-2">Status</p>
                <p class="mb-3">@include('partials.status-pembelian-badge', ['status' => $status])</p>
                <p class="text-muted-bp small mb-2">Metode pembayaran</p>
                <p class="text-white text-uppercase mb-3">{{ $metode ?? '—' }}</p>
                @if (in_array($status, ['dikirim', 'selesai'], true) && $resiPengiriman)
                    <p class="text-muted-bp small mb-2">Bukti resi</p>
                    <p class="mb-3">
                        <a href="{{ asset('storage/'.$resiPengiriman) }}" target="_blank" rel="noopener" class="btn btn-bp-outline-blue btn-sm">Lihat bukti resi</a>
                    </p>
                @endif
                <p class="text-muted-bp small mb-1">Total bayar</p>
                <p class="h4 text-info fw-bold mb-0">Rp{{ number_format($total, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>
@endsection
