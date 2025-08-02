<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\JenisKunjungan;
use App\Models\Pasien;
use App\Models\Pegawai;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    // Kunjungan
    public function index()
    {
        $kunjungan = Kunjungan::with([
            'pasien',
            'jenisKunjungan',
            'dokter',
            'petugasPendaftaran'
        ])->get();

        return view('kunjungan.index', [
            'kunjungan' => $kunjungan,
            'pasien' => Pasien::all(),
            'jenis_kunjungan' => JenisKunjungan::all(),
            'dokter' => Pegawai::whereHas('pengguna.peran', function($q) {
                $q->where('nama_peran', 'Dokter');
            })->get(),
            'petugas' => Pegawai::whereHas('pengguna.peran', function($q) {
                $q->where('nama_peran', 'Petugas Pendaftaran');
            })->get()
        ]);
    }

    public function create()
    {
        $pasien = Pasien::orderBy('nama_lengkap')->get();
        $jenis_kunjungan = JenisKunjungan::orderBy('nama_jenis')->get();
        
        return view('kunjungan.create', compact('pasien', 'jenis_kunjungan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pasien' => 'required|exists:pasien,id',
            'id_jenis_kunjungan' => 'required|exists:jenis_kunjungan,id',
            'keluhan' => 'required'
        ]);
        
        Kunjungan::create($request->all());
        return redirect()->route('kunjungan.index')->with('success', 'Kunjungan berhasil didaftarkan');
    }

    // Jenis Kunjungan
    public function storeJenis(Request $request)
    {
        $request->validate([
            'nama_jenis' => 'required|unique:jenis_kunjungan',
            'warna_label' => 'required'
        ]);
        
        JenisKunjungan::create($request->all());
        return redirect()->route('kunjungan.index')->with('success', 'Jenis kunjungan berhasil ditambahkan');
    }

    public function updateJenis(Request $request, JenisKunjungan $jenis)
    {
        $request->validate([
            'nama_jenis' => 'required|unique:jenis_kunjungan,nama_jenis,'.$jenis->id,
            'warna_label' => 'required'
        ]);
        
        $jenis->update($request->all());
        return redirect()->route('kunjungan.index')->with('success', 'Jenis kunjungan berhasil diperbarui');
    }

    public function destroyJenis(JenisKunjungan $jenis)
    {
        $jenis->delete();
        return redirect()->route('kunjungan.index')->with('success', 'Jenis kunjungan berhasil dihapus');
    }
}