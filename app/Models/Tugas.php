<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'jadwalharian_id',
        'users_id',
        'DESK_TUGAS',
        'TENGGAT_WAKTU',
        'STATUS',
        'CATATAN',
        'Skala_Prioritas',
        'reminded_at',
    ];

    protected $casts = [
        'STATUS' => 'integer',
        'Skala_Prioritas' => 'integer',
        'reminded_at' => 'datetime',
    ];

    public function jadwalHarian()
    {
        return $this->belongsTo(Catatan::class, 'jadwalharian_id', 'id');
    }

    public function users()
    {
        return $this->belongsTo(Users::class, 'users_id');
    }
}
