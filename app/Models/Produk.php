<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Produk extends Model
{
    use HasFactory;

    protected $table = 'produk';

    protected $primaryKey = 'kode_produk';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'kode_produk',
        'nama_produk',
        'tipe_kendaraan',
        'kategori_id',
        'harga',
        'stok',
        'gambar',
        'brand_id',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'kode_produk';
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function brand(): BelongsTo
    {
        return $this->belongsTo(Brand::class, 'brand_id');
    }

    public function pembelians(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'kode_produk', 'kode_produk');
    }
}
