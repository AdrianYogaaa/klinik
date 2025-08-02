<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisKunjungan extends Model
{
    use HasFactory;

    protected $table = 'jenis_kunjungan';
    protected $primaryKey = 'id_jenis_kunjungan';

    protected $fillable = [
        'nama_jenis',
        'deskripsi',
        'is_bpjs',
        'warna_label'
    ];

    public function kunjungan()
    {
        return $this->hasMany(Kunjungan::class, 'id_jenis_kunjungan');
    }
}