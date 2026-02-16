<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ruangan extends Model
{
    protected $table = 'ruangan';

    protected $fillable = [
        'nama_ruangan'
    ];

    // RELASI
    public function inventaris()
    {
        return $this->hasMany(Inventaris::class);
    }
}

