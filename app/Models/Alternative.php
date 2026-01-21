<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\Penilaian;

class Alternative extends Model
{
    use HasFactory;

    protected $table = 'alternatives';

    protected $fillable = [
        'nama_peneliti',
        'judul',
        'tahun',
        'bidang',
    ];

    public function penilaians()
    {
        return $this->hasMany(Penilaian::class);
    }
}