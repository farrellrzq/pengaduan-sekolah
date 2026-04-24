<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InputLaporan extends Model {
    protected $table = 'input_laporan';
    protected $primaryKey = 'id_pelaporan';
    // public $incrementing = true;

    protected $fillable = [
        'nis',
        'id_kategori',
        'lokasi',
        'ket',
        'foto'
        ];

    public function siswa() {
        return $this->belongsTo(Siswa::class,'nis','nis');
    }

    public function kategori() {
        return $this->belongsTo(Kategori::class,'id_kategori','id_kategori');
    }

    public function laporan() {
        return $this->hasOne(Laporan::class,'id_pelaporan','id_pelaporan');
    }
}

