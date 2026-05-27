<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->text('alamat')->nullable();
            $table->string('no_hp', 30)->nullable();
        });

        Schema::table('pembelian', function (Blueprint $table) {
            $table->string('pesanan_id', 36)->nullable()->index();
            $table->string('metode_pembayaran', 16)->nullable();
            $table->string('resi_pengiriman', 255)->nullable();
        });

        DB::statement('UPDATE pembelian SET pesanan_id = id_pembelian WHERE pesanan_id IS NULL');
    }

    public function down(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            $table->dropColumn(['pesanan_id', 'metode_pembayaran', 'resi_pengiriman']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['alamat', 'no_hp']);
        });
    }
};
