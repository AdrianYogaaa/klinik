<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'username',
        'password',
        'email',
        'id_peran',
        'aktif',
    ];

    protected $hidden = [
        'password',
    ];

    public function peran()
    {
        return $this->belongsTo(Peran::class, 'id_peran');
    }

    public function pegawai()
    {
        return $this->hasOne(Pegawai::class, 'id_pengguna');
    }
}