<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';
    protected $primaryKey = 'id_kategori';

    protected $fillable = [
        'ket_kategori'
        ];

    public function laporan(){
        return $this->hasMany(Laporan::class,'id_kategori','id_kategori');
    }
}
