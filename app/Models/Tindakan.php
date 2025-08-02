<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tindakan extends Model
{
    use HasFactory;

    protected $table = 'tindakan';
    protected $primaryKey = 'id_tindakan';

    protected $fillable = [
        'id_kunjungan',
        'id_layanan',
        'jumlah',
        'catatan',
        'ditangani_oleh',
        'harga_aktual'
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan');
    }

    public function layanan()
    {
        return $this->belongsTo(LayananMedis::class, 'id_layanan');
    }

    public function petugas()
    {
        return $this->belongsTo(Pegawai::class, 'ditangani_oleh');
    }
}