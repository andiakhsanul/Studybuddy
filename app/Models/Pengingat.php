<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengingat extends Model
{
    use HasFactory;

    protected $table = 'pengingat';

    protected $fillable = [
        'users_id',
        'TANGGAL_PENGINGAT',
        'KETERANGAN',
        'JUDUL_PENGINGAT',
    ];

    protected $casts = [
        'TANGGAL_PENGINGAT' => 'datetime',
    ];

    public function users()
    {
        return $this->belongsTo(Users::class, 'users_id');
    }
}
