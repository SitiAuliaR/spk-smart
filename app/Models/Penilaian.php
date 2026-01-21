<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penilaian extends Model
{
    protected $table = 'penilaians';

    protected $fillable = [
        'alternative_id',
        'variabel_id',
        'nilai'
    ];

    public function alternative()
    {
        return $this->belongsTo(Alternative::class);
    }

    public function variabel()
    {
        return $this->belongsTo(Variabel::class);
    }
}