<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Saldo extends Model
{
    protected $table = 'saldo';
    protected $primaryKey = 'id_saldo';
    protected $fillable = ['id_user', 'saldo_aktif'];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
