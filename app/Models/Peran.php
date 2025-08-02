<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peran extends Model
{
    use HasFactory;

    protected $table = 'peran';
    protected $primaryKey = 'id_peran';

    protected $fillable = [
        'nama_peran',
        'deskripsi',
    ];

    public function pengguna()
    {
        return $this->hasMany(Pengguna::class, 'id_peran');
    }
}