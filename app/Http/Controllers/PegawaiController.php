<?php

namespace App\Http\Controllers;

use App\Models\Pegawai;
use App\Models\Pengguna;
use App\Models\Provinsi;
use App\Models\KabupatenKota;
use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    public function index()
    {
        $pegawai = Pegawai::with(['pengguna', 'provinsi', 'kabupatenKota'])->get();
        $provinsi = Provinsi::all();
        $kabupaten = KabupatenKota::all();
        
        return view('pegawai.index', compact('pegawai', 'provinsi', 'kabupaten'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nik' => 'required|unique:pegawai',
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'id_provinsi' => 'required',
            'id_kabupaten_kota' => 'required',
            'jabatan' => 'required'
        ]);

        Pegawai::create($request->all());

        return response()->json(['success' => 'Pegawai berhasil ditambahkan']);
    }

    public function show($id)
    {
        $pegawai = Pegawai::with(['provinsi', 'kabupatenKota'])->findOrFail($id);
        return response()->json($pegawai);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nik' => 'required|unique:pegawai,nik,'.$id,
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required',
            'id_provinsi' => 'required',
            'id_kabupaten_kota' => 'required',
            'jabatan' => 'required'
        ]);

        $pegawai = Pegawai::findOrFail($id);
        $pegawai->update($request->all());

        return response()->json(['success' => 'Pegawai berhasil diperbarui']);
    }

    public function destroy($id)
    {
        Pegawai::destroy($id);
        return response()->json(['success' => 'Pegawai berhasil dihapus']);
    }

    public function getKabupaten($provinsi_id)
    {
        $kabupaten = KabupatenKota::where('id_provinsi', $provinsi_id)->get();
        return response()->json($kabupaten);
    }
}