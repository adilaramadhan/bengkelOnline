<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian', function (Blueprint $table) {
            $table->string('id_pembelian', 36)->primary();
            $table->string('user_id', 36);
            $table->string('kode_produk', 50);
            $table->integer('jumlah');
            $table->unsignedBigInteger('total_bayar');
            $table->timestamp('tanggal_transaksi')->useCurrent();
            $table->string('status', 24)->default('pending');
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('kode_produk')->references('kode_produk')->on('produk')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
