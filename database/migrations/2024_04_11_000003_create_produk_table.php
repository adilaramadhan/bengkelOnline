<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produk', function (Blueprint $table) {
            $table->string('kode_produk', 50)->primary();
            $table->string('nama_produk', 255);
            $table->string('tipe_kendaraan', 255);
            $table->string('kategori_id', 36);
            $table->unsignedBigInteger('harga');
            $table->integer('stok')->default(0);
            $table->string('gambar', 255)->nullable();
            $table->string('brand_id', 36);
            $table->timestamps();

            $table->foreign('kategori_id')->references('id')->on('kategori')->restrictOnDelete();
            $table->foreign('brand_id')->references('id')->on('brand')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
