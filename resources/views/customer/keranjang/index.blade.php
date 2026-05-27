@extends('layouts.bengkel')

@section('title', 'Keranjang belanja — '.config('app.name'))

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="h2 fw-bold text-white mb-0">Keranjang belanja</h1>
        <a href="{{ route('customer.dashboard') }}" class="btn btn-bp-outline-blue btn-sm">Kembali</a>
    </div>

    @if ($items->isEmpty())
        <div class="card card-bengkel p-5 text-center">
            <p class="text-muted-bp mb-3">Keranjang masih kosong.</p>
            <a href="{{ route('katalog') }}" class="btn btn-bp-orange">Jelajahi katalog</a>
        </div>
    @else
        <div class="card border-0 shadow-sm mb-0 table-bengkel-cart">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="cart-table">
                    <thead class="table-light">
                        <tr>
                            <th style="width:2.5rem;" class="text-center">
                                <span class="visually-hidden">Pilih checkout</span>
                            </th>
                            <th>Produk</th>
                            <th class="text-nowrap">Harga</th>
                            <th style="width:8rem;">Jumlah</th>
                            <th class="text-nowrap">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $row)
                            @php $p = $row->produk; $harga = (int) ($p?->harga ?? 0); @endphp
                            <tr class="cart-row" data-keranjang-id="{{ $row->id }}" data-harga="{{ $harga }}" data-max="{{ $p?->stok }}">
                                <td class="text-center">
                                    <input class="form-check-input cart-select" type="checkbox" value="{{ $row->id }}" checked aria-label="Pilih untuk checkout">
                                </td>
                                <td>
                                    <div class="d-flex gap-3 align-items-center">
                                        <div class="bg-black bg-opacity-25 rounded ratio ratio-1x1 flex-shrink-0" style="width:3.5rem;">
                                            @if ($p?->gambar)
                                                <img src="{{ asset('storage/'.$p->gambar) }}" alt="" class="object-fit-cover rounded w-100 h-100">
                                            @endif
                                        </div>
                                        <div>
                                            <div class="fw-semibold text-white">{{ $p?->nama_produk }}</div>
                                            <div class="small text-muted-bp">{{ $p?->kode_produk }} — maks {{ $p?->stok }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-nowrap text-white cart-price">Rp{{ number_format($harga, 0, ',', '.') }}</td>
                                <td>
                                    <input type="number" min="1" max="{{ $p?->stok }}" value="{{ $row->jumlah }}" class="form-control form-control-sm qty-input" aria-label="Jumlah">
                                </td>
                                <td class="text-nowrap fw-semibold text-white cart-subtotal">Rp{{ number_format($row->lineSubtotal(), 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('customer.keranjang.destroy', $row) }}" onsubmit="return confirm('Hapus dari keranjang?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="4" class="text-end text-muted-bp text-uppercase small">Total keranjang</td>
                            <td colspan="2" class="fw-bold text-white" id="cart-grand-total">Rp{{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        <div class="d-flex justify-content-end mt-4">
            <button type="button" class="btn btn-bp-orange btn-lg px-5" id="btn-checkout-keranjang">Lanjut ke checkout</button>
        </div>
        @push('scripts')
        <script>
            (function () {
                const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const fmt = function (n) {
                    return 'Rp' + new Intl.NumberFormat('id-ID').format(n);
                };

                const updateGrandTotal = function () {
                    let total = 0;
                    document.querySelectorAll('.cart-row').forEach(function (row) {
                        const checkbox = row.querySelector('.cart-select');
                        if (checkbox && checkbox.checked) {
                            const subtotalText = row.querySelector('.cart-subtotal').textContent.replace(/\D/g, '');
                            total += parseInt(subtotalText, 10) || 0;
                        }
                    });
                    document.getElementById('cart-grand-total').textContent = fmt(total);
                };

                let t = null;
                document.querySelectorAll('.cart-row').forEach(function (row) {
                    const input = row.querySelector('.qty-input');
                    const checkbox = row.querySelector('.cart-select');

                    if (checkbox) {
                        checkbox.addEventListener('change', updateGrandTotal);
                    }

                    if (!input) return;
                    input.addEventListener('input', function () {
                        clearTimeout(t);
                        t = setTimeout(function () {
                            let qty = parseInt(input.value, 10) || 1;
                            const max = parseInt(row.dataset.max, 10);
                            if (qty < 1) qty = 1;
                            if (qty > max) qty = max;
                            input.value = qty;
                            const id = row.dataset.keranjangId;
                            const harga = parseInt(row.dataset.harga, 10);
                            fetch(@json(url('customer/keranjang')) + '/' + id, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': token,
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({ jumlah: qty })
                            }).then(function (r) {
                                if (!r.ok) return r.json().then(function (d) { throw new Error(d.message || 'Gagal'); });
                                return r.json();
                            }).then(function (data) {
                                row.querySelector('.cart-subtotal').textContent = data.subtotal_formatted;
                                updateGrandTotal();
                            }).catch(function () {
                                window.location.reload();
                            });
                        }, 400);
                    });
                });
                document.getElementById('btn-checkout-keranjang').addEventListener('click', function () {
                    const ids = Array.from(document.querySelectorAll('.cart-select:checked')).map(function (el) { return el.value; });
                    if (!ids.length) {
                        alert('Pilih minimal satu item untuk checkout.');
                        return;
                    }
                    const p = new URLSearchParams();
                    ids.forEach(function (id) { p.append('selected[]', id); });
                    window.location.href = @json(route('customer.pembelian.checkout')) + '?' + p.toString();
                });
            })();
        </script>
        @endpush
    @endif
@endsection
