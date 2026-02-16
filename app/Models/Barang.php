<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'kode_barang';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'merk_type',
        'satuan',
        'ukuran_konstruksi',
        'foto'
    ];

    // RELASI
    public function inventaris()
    {
        return $this->hasMany(Inventaris::class, 'kode_barang', 'kode_barang');
    }
}

