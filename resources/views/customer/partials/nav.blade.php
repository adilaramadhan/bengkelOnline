<x-panel-nav-link :href="route('customer.dashboard')" :active="request()->routeIs('customer.dashboard')">Dashboard</x-panel-nav-link>
<x-panel-nav-link :href="route('customer.produk.index')" :active="request()->routeIs('customer.produk.*')">Katalog Produk</x-panel-nav-link>
<x-panel-nav-link :href="route('customer.pembelian.index')" :active="request()->routeIs('customer.pembelian.*')">Pesanan Saya</x-panel-nav-link>
