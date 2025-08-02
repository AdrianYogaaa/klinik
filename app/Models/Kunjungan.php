<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';
    protected $primaryKey = 'id_kunjungan';

    protected $fillable = [
        'id_pasien',
        'id_jenis_kunjungan',
        'tanggal_kunjungan',
        'keluhan',
        'status',
        'didaftarkan_oleh',
        'id_dokter',
        'no_bpjs',
        'no_rujukan',
        'penjamin'
    ];

    public function pasien()
    {
        return $this->belongsTo(Pasien::class, 'id_pasien');
    }

    public function jenisKunjungan()
    {
        return $this->belongsTo(JenisKunjungan::class, 'id_jenis_kunjungan');
    }

    public function petugasPendaftaran()
    {
        return $this->belongsTo(Pegawai::class, 'didaftarkan_oleh');
    }

    public function dokter()
    {
        return $this->belongsTo(Pegawai::class, 'id_dokter');
    }

    public function tindakan()
    {
        return $this->hasMany(Tindakan::class, 'id_kunjungan');
    }

    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_kunjungan');
    }

    public function tagihan()
    {
        return $this->hasOne(Tagihan::class, 'id_kunjungan');
    }
}