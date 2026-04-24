<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class laporan extends Model
{
    protected $table = 'laporan';
    protected $fillable = [
        'id_pelaporan',
        'status',
        'id_kategori',
        'feedback',
        'foto_before',
        'foto_after'
    ];


    public function inputLaporan()
    {
        return $this->belongsTo(InputLaporan::class, 'id_pelaporan', 'id_pelaporan');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }
}
