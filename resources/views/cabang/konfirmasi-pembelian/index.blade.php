@extends('layouts.bengkel')

@section('title', 'Konfirmasi pembayaran — '.config('app.name'))

@section('content')
    <div class="d-flex flex-column flex-md-row flex-wrap justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1 text-white">Konfirmasi pembayaran</h1>
            <p class="text-muted-bp small mb-0">Ubah status transaksi pelanggan.</p>
        </div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('cabang.dashboard') }}" class="btn btn-bp-outline-blue btn-sm">Kembali</a>
            <form method="GET" action="{{ route('cabang.konfirmasi-pembelian.index') }}" class="d-flex align-items-center gap-2">
                <label class="text-muted-bp small mb-0">Status</label>
                <select name="status" class="form-select form-select-sm" style="width: 10rem;" onchange="this.form.submit()">
                    <option value="semua" {{ ($filter ?? 'semua') === 'semua' ? 'selected' : '' }}>Semua</option>
                    <option value="pending" {{ ($filter ?? '') === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ ($filter ?? '') === 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="dikirim" {{ ($filter ?? '') === 'dikirim' ? 'selected' : '' }}>Dikirim</option>
                    <option value="selesai" {{ ($filter ?? '') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="rejected" {{ ($filter ?? '') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Alamat</th>
                        <th>Produk</th>
                        <th>Total bayar</th>
                        <th>Status</th>
                        <th style="min-width: 16rem;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembelians as $order)
                        @php
                            $locked = in_array($order->status, ['selesai', 'rejected'], true);
                            $names = $order->items->map(fn ($l) => $l->produk?->nama_produk.' × '.$l->jumlah)->filter();
                        @endphp
                        <tr>
                            <td class="text-white">{{ ($pembelians->currentPage() - 1) * $pembelians->perPage() + $loop->iteration }}</td>
                            <td><code class="text-info">#{{ substr($order->pesanan_id, 0, 8) }}</code></td>
                            <td class="text-nowrap text-white">{{ $order->tanggal_transaksi?->format('Y-m-d H:i:s') }}</td>
                            <td>
                                <div class="fw-semibold text-white">{{ $order->user?->displayName() }}</div>
                                <div class="text-muted-bp" style="font-size: 0.75rem;">{{ $order->user?->email }}</div>
                            </td>
                            <td class="text-white" style="max-width: 12rem;">
                                <span class="d-inline-block text-truncate w-100" title="{{ $order->user?->alamat }}">{{ $order->user?->alamat ? Str::limit($order->user->alamat, 80) : '—' }}</span>
                            </td>
                            <td class="text-white">
                                <div class="fw-semibold">{{ $order->items->count() }} produk</div>
                                <ul class="mb-0 ps-3 text-muted-bp" style="font-size: 0.75rem;">
                                    @foreach ($names->take(3) as $line)
                                        <li>{{ $line }}</li>
                                    @endforeach
                                    @if ($names->count() > 3)
                                        <li>…</li>
                                    @endif
                                </ul>
                            </td>
                            <td class="text-nowrap text-white">Rp{{ number_format($order->total_bayar, 0, ',', '.') }}</td>
                            <td>@include('partials.status-pembelian-badge', ['status' => $order->status])</td>
                            <td>
                                @if ($locked)
                                    <div class="d-flex flex-column gap-1">
                                        @if ($order->resi_pengiriman)
                                            <a href="{{ asset('storage/'.$order->resi_pengiriman) }}" target="_blank" rel="noopener" class="small">Lihat resi</a>
                                        @else
                                            <span class="text-muted-bp small">—</span>
                                        @endif
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('cabang.konfirmasi-pembelian.update', $order->pesanan_id) }}" class="d-flex flex-column align-items-stretch gap-2" enctype="multipart/form-data" data-order-form>
                                        @csrf
                                        @method('PATCH')
                                        <div class="d-flex flex-wrap align-items-center gap-2">
                                            <select name="status" class="form-select form-select-sm status-select" style="width: 10rem;">
                                                @if ($order->status === 'pending')
                                                    <option value="diproses">Diproses</option>
                                                    <option value="selesai">Selesai</option>
                                                    <option value="rejected">Rejected</option>
                                                @elseif ($order->status === 'diproses')
                                                    <option value="dikirim">Dikirim</option>
                                                    <option value="selesai">Selesai</option>
                                                    <option value="rejected">Rejected</option>
                                                @elseif ($order->status === 'dikirim')
                                                    <option value="selesai">Selesai</option>
                                                    <option value="rejected">Rejected</option>
                                                @endif
                                            </select>
                                            <button type="submit" class="btn btn-bp-orange btn-sm">Simpan</button>
                                        </div>
                                        <div class="resi-upload-wrap d-none" data-resi-wrap>
                                            <label class="form-label small text-muted-bp mb-1">Unggah bukti resi pengiriman <span class="text-warning">(wajib)</span></label>
                                            <input type="file" name="resi" class="form-control form-control-sm" accept=".jpg,.jpeg,.png,.pdf,.webp" data-resi-input>
                                            <span class="text-muted-bp" style="font-size: 0.7rem;">JPG, PNG, PDF, WebP — maks. 4 MB</span>
                                        </div>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-secondary py-5">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $pembelians->links() }}</div>
    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('form[data-order-form]').forEach(function (form) {
                var sel = form.querySelector('.status-select');
                var wrap = form.querySelector('[data-resi-wrap]');
                var input = form.querySelector('[data-resi-input]');
                if (!sel || !wrap || !input) return;
                function sync() {
                    var show = sel.value === 'dikirim';
                    wrap.classList.toggle('d-none', !show);
                    input.required = show;
                }
                sel.addEventListener('change', sync);
                sync();
            });
        });
    </script>
    @endpush
@endsection
