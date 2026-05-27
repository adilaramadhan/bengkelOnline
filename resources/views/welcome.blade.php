<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Bengkel Online</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-dark text-white min-vh-100 d-flex flex-column">
    <div class="flex-grow-1 position-relative overflow-hidden">
        <div class="position-absolute top-0 start-0 w-100 h-100 opacity-25" style="background: radial-gradient(circle at 20% 20%, #6366f1 0%, transparent 45%), radial-gradient(circle at 80% 60%, #0ea5e9 0%, transparent 40%);"></div>
        <div class="container position-relative py-5">
            <header class="d-flex flex-column flex-md-row align-items-md-center justify-content-md-between gap-3 mb-5">
                <span class="fs-4 fw-semibold">Toko Bengkel Online</span>
                <div class="d-flex flex-wrap gap-2">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm">Masuk ke panel</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">Daftar pelanggan</a>
                        @endif
                    @endauth
                </div>
            </header>

            <main class="col-lg-10 col-xl-9">
                <p class="text-uppercase small text-info fw-semibold mb-2 tracking-wide">Laravel 10 · MySQL · Bootstrap 5</p>
                <h1 class="display-5 fw-bold mb-4">Sparepart otomotif dengan konfirmasi cabang terpusat.</h1>
                <p class="lead text-white-50 mb-5">
                    Satu halaman login untuk Admin Pusat, Admin Cabang, dan Pelanggan. Setelah masuk, Anda diarahkan ke dashboard sesuai peran.
                </p>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="card h-100 bg-white bg-opacity-10 border border-light border-opacity-25 text-white">
                            <div class="card-body">
                                <h3 class="h6 text-info">ADM_PUSAT</h3>
                                <p class="small mb-0 text-white-50">Kategori, brand, admin cabang, laporan pembelian.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 bg-white bg-opacity-10 border border-light border-opacity-25 text-white">
                            <div class="card-body">
                                <h3 class="h6 text-info">ADM_CAB</h3>
                                <p class="small mb-0 text-white-50">Produk &amp; gambar, konfirmasi pembelian.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card h-100 bg-white bg-opacity-10 border border-light border-opacity-25 text-white">
                            <div class="card-body">
                                <h3 class="h6 text-info">Pelanggan</h3>
                                <p class="small mb-0 text-white-50">Katalog, pesanan, status konfirmasi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
