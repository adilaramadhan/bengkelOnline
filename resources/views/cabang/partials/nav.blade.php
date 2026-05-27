<x-panel-nav-link :href="route('cabang.dashboard')" :active="request()->routeIs('cabang.dashboard')">Dashboard</x-panel-nav-link>
<x-panel-nav-link :href="route('cabang.produk.index')" :active="request()->routeIs('cabang.produk.*')">Produk</x-panel-nav-link>
<x-panel-nav-link :href="route('cabang.konfirmasi-pembelian.index')" :active="request()->routeIs('cabang.konfirmasi-pembelian.*')">Konfirmasi Pembelian</x-panel-nav-link>
