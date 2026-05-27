@extends('layouts.bengkel')

@section('title', 'Pesanan Saya — '.config('app.name'))

@section('content')
    <h1 class="h3 mb-1 text-white">Pesanan Saya</h1>
    <p class="text-muted-bp small mb-4">Status konfirmasi dari admin cabang.</p>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Ringkasan</th>
                        <th>Metode</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembelians as $order)
                        <tr>
                            <td class="text-nowrap text-white">{{ $order->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                            <td class="text-white">
                                <div class="fw-semibold">{{ $order->items->count() }} produk</div>
                                <div class="text-muted-bp" style="font-size: 0.75rem;">
                                    {{ $order->items->map(fn ($l) => $l->produk?->nama_produk)->filter()->take(2)->join(', ') }}
                                    @if ($order->items->count() > 2)
                                        …
                                    @endif
                                </div>
                            </td>
                            <td class="text-white text-uppercase small">{{ $order->metode_pembayaran ?? '—' }}</td>
                            <td class="text-nowrap text-white">Rp{{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                            <td>@include('partials.status-pembelian-badge', ['status' => $order->status])</td>
                            <td>
                                <a href="{{ route('customer.pesanan.show', $order->pesanan_id) }}" class="btn btn-sm btn-bp-outline-blue">Detail pesanan</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-5">Belum ada pesanan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $pembelians->links() }}</div>
@endsection
