<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Provinsi;
use App\Models\KabupatenKota;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index()
    {
        $pasien = Pasien::with(['provinsi', 'kabupatenKota'])->get();
        $provinsi = Provinsi::all();
        $kabupaten = KabupatenKota::all();
        
        return view('pasien.index', compact('pasien', 'provinsi', 'kabupaten'));
    }

    public function create()
    {
        $provinsi = Provinsi::all();
        return view('pasien.create', compact('provinsi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_rekam_medis' => 'required|unique:pasien',
            'nik' => 'required|unique:pasien',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required'
        ]);

        Pasien::create($request->all());

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil ditambahkan');
    }

    public function show($id)
    {
        $pasien = Pasien::with(['provinsi', 'kabupatenKota'])
                    ->findOrFail($id);
                    
        return view('pasien.show', compact('pasien'));
    }

    public function edit(Pasien $pasien)
    {
        $provinsi = Provinsi::all();
        $kabupaten = KabupatenKota::where('id_provinsi', $pasien->id_provinsi)->get();
        return view('pasien.edit', compact('pasien', 'provinsi', 'kabupaten'));
    }

    public function update(Request $request, Pasien $pasien)
    {
        $request->validate([
            'no_rekam_medis' => 'required|unique:pasien,no_rekam_medis,'.$pasien->id,
            'nik' => 'required|unique:pasien,nik,'.$pasien->id,
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required'
        ]);

        $pasien->update($request->all());

        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil diperbarui');
    }

    public function destroy(Pasien $pasien)
    {
        $pasien->delete();
        return redirect()->route('pasien.index')->with('success', 'Pasien berhasil dihapus');
    }

    public function getKabupaten($provinsi_id)
    {
        $kabupaten = KabupatenKota::where('id_provinsi', $provinsi_id)->get();
        return response()->json($kabupaten);
    }
}