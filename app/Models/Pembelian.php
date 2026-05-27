<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Pembelian extends Model
{
    use HasFactory;

    protected $table = 'pembelian';

    protected $primaryKey = 'id_pembelian';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'pesanan_id',
        'kode_produk',
        'jumlah',
        'total_bayar',
        'tanggal_transaksi',
        'status',
        'metode_pembayaran',
        'resi_pengiriman',
    ];

    protected $casts = [
        'jumlah' => 'integer',
        'total_bayar' => 'integer',
        'tanggal_transaksi' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Pembelian $pembelian) {
            if (empty($pembelian->id_pembelian)) {
                $pembelian->id_pembelian = (string) Str::uuid();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'id_pembelian';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'kode_produk', 'kode_produk');
    }

    public static function distinctPesananCountForUser(string $userId): int
    {
        return (int) static::query()
            ->where('user_id', $userId)
            ->selectRaw('count(distinct pesanan_id) as aggregate')
            ->value('aggregate');
    }

    public static function syncGroup(string $pesananId, array $attributes): int
    {
        return static::query()->where('pesanan_id', $pesananId)->update($attributes);
    }
}
