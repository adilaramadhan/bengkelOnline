<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasUuids, Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'password',
        'role',
        'alamat',
        'no_hp',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function pembelians(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'user_id');
    }

    public function keranjangItems(): HasMany
    {
        return $this->hasMany(Keranjang::class, 'user_id');
    }

    public function displayName(): string
    {
        return $this->nama ?: $this->username;
    }

    public function hasCompleteShippingProfile(): bool
    {
        return filled(trim((string) $this->alamat)) && filled(trim((string) $this->no_hp));
    }

    public function dashboardRoute(): string
    {
        return match ($this->role) {
            'ADM_PUSAT' => route('pusat.dashboard'),
            'ADM_CAB' => route('cabang.dashboard'),
            'User' => route('customer.dashboard'),
            default => route('customer.dashboard'),
        };
    }

    public function isPusat(): bool
    {
        return $this->role === 'ADM_PUSAT';
    }

    public function isCabang(): bool
    {
        return $this->role === 'ADM_CAB';
    }

    public function isCustomer(): bool
    {
        return $this->role === 'User';
    }
}
