<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    public function index()
    {
        $obat = Obat::all();
        return view('obat.index', compact('obat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_obat' => 'required|unique:obat',
            'nama_obat' => 'required',
            'kategori' => 'required',
            'satuan' => 'required',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|numeric'
        ]);

        Obat::create($request->all());

        return response()->json(['success' => 'Obat berhasil ditambahkan']);
    }

    public function show($id)
    {
        $obat = Obat::findOrFail($id);
        return response()->json($obat);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_obat' => 'required|unique:obat,kode_obat,'.$id,
            'nama_obat' => 'required',
            'kategori' => 'required',
            'satuan' => 'required',
            'harga_jual' => 'required|numeric',
            'stok' => 'required|numeric'
        ]);

        $obat = Obat::findOrFail($id);
        $obat->update($request->all());

        return response()->json(['success' => 'Obat berhasil diperbarui']);
    }

    public function destroy($id)
    {
        Obat::destroy($id);
        return response()->json(['success' => 'Obat berhasil dihapus']);
    }
}