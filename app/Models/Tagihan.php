<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tagihan';
    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'id_kunjungan',
        'no_tagihan',
        'status',
        'subtotal_layanan',
        'subtotal_obat',
        'diskon',
        'catatan',
        'dibuat_oleh'
    ];

    public function kunjungan()
    {
        return $this->belongsTo(Kunjungan::class, 'id_kunjungan');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_tagihan');
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class, 'dibuat_oleh');
    }
}