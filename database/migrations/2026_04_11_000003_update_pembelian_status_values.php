<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        // Harus lebarkan kolom dulu: ENUM lama tidak menerima nilai 'diproses'.
        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE pembelian MODIFY COLUMN status VARCHAR(24) NOT NULL DEFAULT 'pending'");
        }

        DB::table('pembelian')->where('status', 'confirmed')->update(['status' => 'diproses']);
    }

    public function down(): void
    {
        $driver = Schema::getConnection()->getDriverName();

        if ($driver === 'mysql') {
            DB::table('pembelian')->whereIn('status', ['diproses', 'selesai'])->update(['status' => 'confirmed']);
            DB::statement("ALTER TABLE pembelian MODIFY COLUMN status ENUM('pending','confirmed','rejected') NOT NULL DEFAULT 'pending'");
        }
    }
};
