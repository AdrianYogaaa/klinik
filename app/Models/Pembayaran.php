<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_tagihan',
        'jumlah',
        'metode_pembayaran',
        'bukti_pembayaran',
        'diterima_oleh',
        'catatan'
    ];

    public function tagihan()
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan');
    }

    public function kasir()
    {
        return $this->belongsTo(Pegawai::class, 'diterima_oleh');
    }
}