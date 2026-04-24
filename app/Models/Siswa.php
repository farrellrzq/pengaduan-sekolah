<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'nis';
    public $incrementing = false;

    protected $fillable = [
        'nis',
        'kelas',
        ];


    public function inputLaporan(){
        return $this->hasMany(InputLaporan::class,'nis','nis');
    }
}
