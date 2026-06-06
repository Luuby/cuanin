<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiSampah extends Model
{
    protected $table = 'transaksi_sampah';
    protected $primaryKey = 'id_transaksi';
    protected $fillable = [
        'id_user', 
        'id_jemput', 
        'id_sampah', 
        'berat_estimasi', 
        'berat_aktual', 
        'total_harga', 
        'status_konfirmasi'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function penjemputan()
    {
        return $this->belongsTo(Penjemputan::class, 'id_jemput');
    }

    public function jenis_sampah()
    {
        return $this->belongsTo(JenisSampah::class, 'id_sampah');
    }
}
