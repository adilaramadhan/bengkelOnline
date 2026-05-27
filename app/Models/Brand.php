<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Brand extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'brand';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'nama_brand',
    ];

    public function produks(): HasMany
    {
        return $this->hasMany(Produk::class, 'brand_id');
    }
}
