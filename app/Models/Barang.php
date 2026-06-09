<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

protected $fillable = [
    'kategori_id',
    'nama_barang',
    'jumlah_stok',
    'stok_minimum',
    'satuan',
    'harga_beli',
    'harga_jual',
    'berat_ukuran',
    'lokasi_simpan',
    'deskripsi',
    'foto_barang'
];

public function kategori()
{
    return $this->belongsTo(Kategori::class);
}

}
