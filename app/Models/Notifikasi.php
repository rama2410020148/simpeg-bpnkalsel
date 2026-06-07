<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';
    protected $primaryKey = 'id_notifikasi';

    public $timestamps = false;

    protected $fillable = [
        'id_pengguna',
        'id_usulan',
        'judul',
        'pesan',
        'status_baca',
        'created_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function pengguna()
    {
        return $this->belongsTo(
            Pengguna::class,
            'id_pengguna',
            'id_pengguna'
        );
    }

    public function usulan()
    {
        return $this->belongsTo(
            Usulan::class,
            'id_usulan',
            'id_usulan'
        );
    }
}