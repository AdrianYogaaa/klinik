<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Pegawai;
use App\Models\Peran;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        $pengguna = Pengguna::with(['pegawai', 'peran'])->get();
        $pegawai = Pegawai::all();
        $peran = Peran::all();
        
        return view('pengguna.index', compact('pengguna', 'pegawai', 'peran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:6',
            'pegawai_id' => 'required',
            'peran_id' => 'required'
        ]);

        Pengguna::create($request->all());

        return response()->json(['success' => 'Pengguna berhasil ditambahkan']);
    }

    public function show($id)
    {
        $pengguna = Pengguna::findOrFail($id);
        return response()->json($pengguna);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'username' => 'required|unique:users,username,'.$id,
            'pegawai_id' => 'required',
            'peran_id' => 'required'
        ]);

        $pengguna = Pengguna::findOrFail($id);
        $pengguna->update($request->all());

        return response()->json(['success' => 'Pengguna berhasil diperbarui']);
    }

    public function destroy($id)
    {
        Pengguna::destroy($id);
        return response()->json(['success' => 'Pengguna berhasil dihapus']);
    }
}