<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catatan extends Model
{
    use HasFactory;

    protected $table = 'jadwalharian';

    protected $fillable = [
        'users_id',
        'kategori_id',
        'HARI',
        'KEGIATAN',
    ];

    public function users()
    {
        return $this->belongsTo(Users::class, 'users_id');
    }

    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'jadwalharian_id', 'id');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
