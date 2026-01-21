<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Variabel extends Model
{
    protected $table = 'variabel';

    protected $fillable = [
        'kode',
        'nama_kriteria',
        'bobot',
        'jenis'
    ];
    
    public function penilaian()
    {
        return $this->hasMany(Penilaian::class, 'variabel_id');
    }
}