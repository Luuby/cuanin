<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',
        'alamat',
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function penjemputan()
    {
        return $this->hasMany(Penjemputan::class, 'id_user');
    }

    public function tugas_penjemputan()
    {
        return $this->hasMany(Penjemputan::class, 'id_petugas');
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiSampah::class, 'id_user');
    }

    public function saldo()
    {
        return $this->hasOne(Saldo::class, 'id_user');
    }

    public function penarikanSaldo()
    {
        return $this->hasMany(PenarikanSaldo::class, 'id_user');
    }

    public function mitra()
    {
        return $this->hasOne(Mitra::class, 'id_user');
    }

    /**
     * Get the first name of the user.
     *
     * @return string
     */
    public function getFirstName()
    {
        return explode(' ', $this->name)[0];
    }
}
