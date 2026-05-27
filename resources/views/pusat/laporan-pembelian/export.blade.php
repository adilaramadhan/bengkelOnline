<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Pembelian</title>
</head>
<body>
    <h3>Laporan Pembelian</h3>
    <p>
        Periode: {{ $from ?: 'Semua' }} s/d {{ $to ?: 'Semua' }}<br>
        Status: {{ $status === 'semua' ? 'Semua' : ucfirst($status) }}<br>
        Dicetak: {{ now()->format('d/m/Y H:i:s') }}
    </p>

    <table border="1" cellspacing="0" cellpadding="6">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Kode Produk</th>
                <th>Jumlah</th>
                <th>Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row->tanggal_transaksi?->format('d/m/Y H:i') }}</td>
                    <td>{{ $row->user?->displayName() }}</td>
                    <td>{{ $row->produk?->nama_produk }}</td>
                    <td>{{ $row->kode_produk }}</td>
                    <td>{{ $row->jumlah }}</td>
                    <td>{{ $row->total_bayar }}</td>
                    <td>{{ $row->status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Tidak ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
