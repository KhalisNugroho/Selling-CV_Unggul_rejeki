<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class kategori_barang extends Model
{
    protected $table = 'kategori_barang';
    protected $primaryKey = 'id_kategori_barang';

    public function barang()
    {
        return $this->hasMany(barang::class, 'id_kategori_barang');
    }

    protected $fillable = [
        'jenis_kategori_barang'
    ];
}
