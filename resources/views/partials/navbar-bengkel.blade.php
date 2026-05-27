@php
    $isPusat = auth()->check() && auth()->user()->isPusat();
    $isCabang = auth()->check() && auth()->user()->isCabang();
    $isCustomer = auth()->check() && auth()->user()->isCustomer();
    $cartBadge = $isCustomer
        ? \App\Models\Keranjang::query()->where('user_id', auth()->id())->count()
        : 0;
@endphp

<nav class="navbar navbar-expand-lg navbar-dark navbar-bengkel sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-white" href="{{ url('/') }}">
            <span class="brand-mark"><i class="bi bi-tools"></i></span>
            <span>{{ config('app.name', 'Bengkel Parts') }}</span>
        </a>
        <button class="navbar-toggler border-secondary" type="button" data-bs-toggle="collapse" data-bs-target="#navMain" aria-controls="navMain" aria-expanded="false" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4 gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('katalog') ? 'active' : '' }}" href="{{ route('katalog') }}">Katalog</a>
                </li>
                @auth
                    @if ($isCustomer)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}" href="{{ route('customer.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('customer.keranjang.*') || request()->routeIs('customer.pembelian.checkout') ? 'active' : '' }}" href="{{ route('customer.keranjang.index') }}">
                                Keranjang
                                @if ($cartBadge > 0)
                                    <span class="badge rounded-pill bg-warning text-dark ms-1">{{ $cartBadge }}</span>
                                @endif
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('customer.pembelian.*') ? 'active' : '' }}" href="{{ route('customer.pembelian.index') }}">Pesanan</a>
                        </li>
                    @elseif ($isCabang)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('cabang.dashboard') ? 'active' : '' }}" href="{{ route('cabang.dashboard') }}">Admin</a>
                        </li>
                    @elseif ($isPusat)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('pusat.dashboard') ? 'active' : '' }}" href="{{ route('pusat.dashboard') }}">Pusat</a>
                        </li>
                    @endif
                @endauth
            </ul>
            <ul class="navbar-nav ms-auto align-items-lg-center gap-2">
                <li class="nav-item">
                    <button type="button" class="btn btn-theme-toggle btn-sm" data-theme-toggle aria-label="Toggle theme" aria-pressed="true" title="Ganti tema">
                        <i class="bi bi-moon-stars-fill"></i>
                        <span class="visually-hidden" data-theme-label>Dark</span>
                    </button>
                </li>
                @guest
                    <li class="nav-item">
                        <a class="btn btn-bp-outline-blue btn-sm px-3" href="{{ route('login') }}">Masuk</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-bp-orange btn-sm px-3" href="{{ route('register') }}">Daftar</a>
                    </li>
                @else
                    <li class="nav-item d-none d-lg-block">
                        <span class="nav-link disabled text-white-50 small py-lg-2">{{ auth()->user()->displayName() }}</span>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-bp-outline-blue btn-sm px-3" href="{{ route('profile.edit') }}">Profil</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-bp-outline-blue btn-sm px-3">Keluar</button>
                        </form>
                    </li>
                @endguest
            </ul>
        </div>
    </div>
</nav>
