<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Keranjang extends Model
{
    protected $table = 'keranjang';

    protected $keyType = 'string';

    public $incrementing = false;

    protected $fillable = [
        'user_id',
        'kode_produk',
        'jumlah',
    ];

    protected static function booted(): void
    {
        static::creating(function (Keranjang $row) {
            if (empty($row->id)) {
                $row->id = (string) Str::uuid();
            }
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class, 'kode_produk', 'kode_produk');
    }

    public function lineSubtotal(): int
    {
        $harga = (int) ($this->produk?->harga ?? 0);

        return $harga * (int) $this->jumlah;
    }
}
