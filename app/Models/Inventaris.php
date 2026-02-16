<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventaris extends Model
{
    protected $table = 'inventaris';

    protected $fillable = [
        'kode_barang',
        'ruangan_id',
        'register',
        'tahun_pembelian',
        'keadaan_barang',
        'jumlah_barang',
        'jumlah_harga',
        'keterangan'
    ];

    // RELASI
    public function barang()
    {
        return $this->belongsTo(Barang::class, 'kode_barang', 'kode_barang');
    }

    public function ruangan()
    {
        return $this->belongsTo(Ruangan::class);
    }
}

