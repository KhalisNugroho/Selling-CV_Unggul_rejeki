<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';

    public function kategori()
    {
        return $this->belongsTo(kategori_barang::class, 'id_kategori_barang');
    }

    protected $fillable = [
        'nama_barang',
        'deskripsi_barang',
        'harga_barang',
        'stok_barang',
        'gambar_barang',
        'diskon',
        'stok_barang',
        'terjual',
        'keterangan_singkat',
        'tanggal',
        'id_kategori_barang'
    ];
}
