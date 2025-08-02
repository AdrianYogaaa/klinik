<?php

namespace App\Http\Controllers;

use App\Models\LayananMedis;
use Illuminate\Http\Request;

class TindakanController extends Controller
{
    public function index()
    {
        $tindakan = LayananMedis::all();
        return view('tindakan.index', compact('tindakan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_layanan' => 'required|unique:layanan_medis',
            'nama_layanan' => 'required',
            'tarif' => 'required|numeric',
        ]);

        LayananMedis::create($request->all());

        return response()->json(['success' => 'Tindakan berhasil ditambahkan']);
    }

    public function show($id)
    {
        $tindakan = LayananMedis::findOrFail($id);
        return response()->json($tindakan);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_layanan' => 'required|unique:layanan_medis,kode_layanan,'.$id,
            'nama_layanan' => 'required',
            'tarif' => 'required|numeric',
        ]);

        $tindakan = LayananMedis::findOrFail($id);
        $tindakan->update($request->all());

        return response()->json(['success' => 'Tindakan berhasil diperbarui']);
    }

    public function destroy($id)
    {
        LayananMedis::findOrFail($id)->delete();
        return response()->json(['success' => 'Tindakan berhasil dihapus']);
    }
}