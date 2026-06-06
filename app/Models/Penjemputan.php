<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjemputan extends Model
{
    protected $table = 'penjemputan';
    protected $primaryKey = 'id_jemput';
    protected $fillable = ['id_user', 'id_petugas', 'tanggal_jemput', 'alamat_jemput', 'status'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'id_petugas');
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiSampah::class, 'id_jemput');
    }
}
