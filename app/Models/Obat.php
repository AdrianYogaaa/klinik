<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $table = 'obat';
    protected $primaryKey = 'id_obat';

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'nama_generik',
        'kategori',
        'satuan',
        'harga_jual',
        'stok',
        'aktif'
    ];

    public function resep()
    {
        return $this->hasMany(Resep::class, 'id_obat');
    }
}