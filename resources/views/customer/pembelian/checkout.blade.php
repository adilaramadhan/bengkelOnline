@extends('layouts.bengkel')

@section('title', 'Entri pembelian — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h2 fw-bold text-white mb-0">Entri pembelian</h1>
        <a href="{{ route('customer.keranjang.index') }}" class="btn btn-bp-outline-blue btn-sm">Kembali</a>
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
                            @foreach ($items as $row)
                                @php $p = $row->produk; @endphp
                                <tr>
                                    <td>
                                        <div class="fw-semibold text-white">{{ $p?->nama_produk }}</div>
                                        <div class="small text-muted-bp">{{ $p?->kode_produk }} @ Rp{{ number_format($p?->harga ?? 0, 0, ',', '.') }}</div>
                                    </td>
                                    <td class="text-center text-white">{{ $row->jumlah }}</td>
                                    <td class="text-end text-nowrap text-white">Rp{{ number_format($row->lineSubtotal(), 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card card-bengkel p-4">
                <h2 class="h5 text-white mb-4">Ringkasan</h2>
                <div class="d-flex justify-content-between align-items-baseline mb-2">
                    <span class="text-muted-bp">Total bayar</span>
                    <span class="h4 text-info mb-0">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <p class="text-muted-bp small mb-3">
                    Status awal: <span class="badge text-bg-warning text-dark">pending</span> — admin akan memproses pesanan Anda.
                </p>
                <form method="POST" action="{{ route('customer.pembelian.checkout.confirm') }}">
                    @csrf
                    @foreach ($ids as $id)
                        <input type="hidden" name="selected[]" value="{{ $id }}">
                    @endforeach
                    <fieldset class="mb-4">
                        <legend class="form-label text-white small mb-2">Metode pembayaran</legend>
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="metode_pembayaran" id="pay-bank" value="bank" required @checked(old('metode_pembayaran', 'bank') === 'bank')>
                            <label class="form-check-label text-white" for="pay-bank">Transfer bank</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="metode_pembayaran" id="pay-qris" value="qris" @checked(old('metode_pembayaran') === 'qris')>
                            <label class="form-check-label text-white" for="pay-qris">QRIS</label>
                        </div>
                        @error('metode_pembayaran')
                            <p class="text-danger small mt-2 mb-0">{{ $message }}</p>
                        @enderror
                    </fieldset>
                    <button type="submit" class="btn btn-bp-orange w-100 mb-2">Konfirmasi pembelian</button>
                </form>
                <a href="{{ route('customer.dashboard') }}" class="btn btn-bp-outline-blue w-100">Kembali ke dashboard</a>
            </div>
        </div>
    </div>
@endsection
