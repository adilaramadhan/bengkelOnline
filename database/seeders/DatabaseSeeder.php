<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Kategori;
use App\Models\Pembelian;
use App\Models\Produk;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->pusat()->create([
            'username' => 'adminpusat',
            'email' => 'pusat@bengkel.test',
            'password' => 'password',
        ]);

        User::factory()->cabang()->create([
            'nama' => 'Admin Cabang',
            'username' => 'admincabang',
            'email' => 'cabang@bengkel.test',
            'password' => 'password',
        ]);

        $customer = User::factory()->create([
            'username' => 'customer',
            'email' => 'customer@bengkel.test',
            'password' => 'password',
            'role' => 'User',
        ]);

        $kat1 = Kategori::create(['nama_kategori' => 'Oli Mesin']);
        $kat2 = Kategori::create(['nama_kategori' => 'Filter']);
        $kat3 = Kategori::create(['nama_kategori' => 'Kampas Rem']);

        $br1 = Brand::create(['nama_brand' => 'Shell']);
        $br2 = Brand::create(['nama_brand' => 'Bosch']);
        $br3 = Brand::create(['nama_brand' => 'NGK']);

        $p1 = Produk::create([
            'kode_produk' => 'PRD-001',
            'nama_produk' => 'Oli Shell Helix 4L',
            'tipe_kendaraan' => 'Mobil Bensin',
            'kategori_id' => $kat1->id,
            'brand_id' => $br1->id,
            'harga' => 350000,
            'stok' => 20,
            'gambar' => null,
        ]);

        $p2 = Produk::create([
            'kode_produk' => 'PRD-002',
            'nama_produk' => 'Filter Udara Bosch',
            'tipe_kendaraan' => 'MPV',
            'kategori_id' => $kat2->id,
            'brand_id' => $br2->id,
            'harga' => 125000,
            'stok' => 35,
            'gambar' => null,
        ]);

        $p3 = Produk::create([
            'kode_produk' => 'PRD-003',
            'nama_produk' => 'Busi NGK Iridium',
            'tipe_kendaraan' => 'Motor Matic',
            'kategori_id' => $kat3->id,
            'brand_id' => $br3->id,
            'harga' => 85000,
            'stok' => 50,
            'gambar' => null,
        ]);

        Pembelian::create([
            'user_id' => $customer->id,
            'kode_produk' => $p2->kode_produk,
            'jumlah' => 2,
            'total_bayar' => $p2->harga * 2,
            'tanggal_transaksi' => now()->subDay(),
            'status' => 'diproses',
        ]);

        Pembelian::create([
            'user_id' => $customer->id,
            'kode_produk' => $p3->kode_produk,
            'jumlah' => 1,
            'total_bayar' => $p3->harga,
            'tanggal_transaksi' => now(),
            'status' => 'pending',
        ]);

        $p2->decrement('stok', 2);
        $p3->decrement('stok', 1);
    }
}
