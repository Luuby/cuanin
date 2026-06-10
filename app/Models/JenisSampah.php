<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisSampah extends Model
{
    protected $table = 'jenis_sampah';
    protected $primaryKey = 'id_sampah';
    protected $fillable = ['nama_sampah', 'harga_per_kg', 'kategori', 'stok'];

    public function transaksi()
    {
        return $this->hasMany(TransaksiSampah::class, 'id_sampah');
    }
}
