<x-panel-nav-link :href="route('pusat.dashboard')" :active="request()->routeIs('pusat.dashboard')">Dashboard</x-panel-nav-link>
<x-panel-nav-link :href="route('pusat.admin-cabang.index')" :active="request()->routeIs('pusat.admin-cabang.*')">Admin Cabang</x-panel-nav-link>
<x-panel-nav-link :href="route('pusat.kategori.index')" :active="request()->routeIs('pusat.kategori.*')">Kategori</x-panel-nav-link>
<x-panel-nav-link :href="route('pusat.brand.index')" :active="request()->routeIs('pusat.brand.*')">Brand</x-panel-nav-link>
<x-panel-nav-link :href="route('pusat.laporan-pembelian.index')" :active="request()->routeIs('pusat.laporan-pembelian.*')">Laporan Pembelian</x-panel-nav-link>
