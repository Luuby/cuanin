<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenarikanSaldo extends Model
{
    protected $table = 'penarikan_saldo';
    protected $primaryKey = 'id_penarikan';
    protected $fillable = [
        'id_user', 
        'nominal', 
        'metode_pembayaran', 
        'nomor_rekening', 
        'atas_nama', 
        'bukti_transfer', 
        'status', 
        'alasan_ditolak'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
