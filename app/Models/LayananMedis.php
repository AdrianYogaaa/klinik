<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LayananMedis extends Model
{
    use HasFactory;

    protected $table = 'layanan_medis';
    protected $primaryKey = 'id_layanan';

    protected $fillable = [
        'kode_layanan',
        'nama_layanan',
        'deskripsi',
        'tarif',
        'aktif'
    ];

    public function tindakan()
    {
        return $this->hasMany(Tindakan::class, 'id_layanan');
    }
}