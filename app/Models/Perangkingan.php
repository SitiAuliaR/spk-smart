<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Perangkingan extends Model
{
   protected $table = 'perangkingan';

    protected $fillable = [
        'nama_peneliti',
        'judul',
        'tahun',
        'bidang',
    ];
}