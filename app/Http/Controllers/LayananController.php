<?php

namespace App\Http\Controllers;

use App\Models\LayananMedis;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    public function index()
    {
        $layanan = LayananMedis::orderBy('nama_layanan')->paginate(10);
        return view('layanan.index', compact('layanan'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_layanan' => 'required|unique:layanan_medis',
            'nama_layanan' => 'required',
            'tarif' => 'required|numeric|min:0'
        ]);

        LayananMedis::create($request->all());
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil ditambahkan');
    }

    public function show($id)
    {
        $layanan = LayananMedis::findOrFail($id);
        return view('layanan.show', compact('layanan'));
    }

    public function edit($id)
    {
        $layanan = LayananMedis::findOrFail($id);
        return view('layanan.edit', compact('layanan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_layanan' => 'required|unique:layanan_medis,kode_layanan,'.$id,
            'nama_layanan' => 'required',
            'tarif' => 'required|numeric|min:0'
        ]);

        $layanan = LayananMedis::findOrFail($id);
        $layanan->update($request->all());
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil diperbarui');
    }

    public function destroy($id)
    {
        $layanan = LayananMedis::findOrFail($id);
        $layanan->delete();
        return redirect()->route('layanan.index')->with('success', 'Layanan berhasil dihapus');
    }
}