<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Users extends Authenticatable
{
    use HasApiTokens, HasFactory;

    protected static function newFactory(): Factory
    {
        return UserFactory::new();
    }

    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = true;

    protected $fillable = [
        'NAMA',
        'NIS',
        'ALAMAT',
        'EMAIL',
        'PASSWORD',
    ];

    protected $hidden = [
        'PASSWORD',
    ];

    protected $casts = [
        'Role' => 'integer',
    ];

    public function getAuthPassword(): string
    {
        return (string) $this->PASSWORD;
    }

    public function isAdmin(): bool
    {
        return (int) $this->Role === 1;
    }

    public function catatans()
    {
        return $this->hasMany(Catatan::class, 'users_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'users_id');
    }

    public function pengingats()
    {
        return $this->hasMany(Pengingat::class, 'users_id');
    }
}
