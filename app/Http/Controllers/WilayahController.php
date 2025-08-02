<?php

namespace App\Http\Controllers;

use App\Models\Provinsi;
use App\Models\KabupatenKota;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    // Provinsi
    public function index()
    {
        $provinsi = Provinsi::orderBy('nama_provinsi')->paginate(10);
        $kabupaten = KabupatenKota::with('provinsi')->orderBy('nama_kabupaten_kota')->paginate(10);
        $provinsi_all = Provinsi::orderBy('nama_provinsi')->get();
        
        return view('wilayah.index', compact('provinsi', 'kabupaten', 'provinsi_all'));
    }

    public function storeProvinsi(Request $request)
    {
        $request->validate(['nama_provinsi' => 'required|unique:provinsi']);
        
        Provinsi::create($request->only('nama_provinsi'));
        return redirect()->route('wilayah.index')->with('success', 'Provinsi berhasil ditambahkan');
    }

    public function updateProvinsi(Request $request, Provinsi $provinsi)
    {
        $request->validate(['nama_provinsi' => 'required|unique:provinsi,nama_provinsi,'.$provinsi->id]);
        
        $provinsi->update($request->only('nama_provinsi'));
        return redirect()->route('wilayah.index')->with('success', 'Provinsi berhasil diperbarui');
    }

    public function destroyProvinsi($id)
    {
        $provinsi = Provinsi::findOrFail($id);
        $provinsi->delete();
        return redirect()->route('wilayah.index')->with('success', 'Provinsi berhasil dihapus');
    }

    // Kabupaten/Kota
    public function storeKabupaten(Request $request)
    {
        $request->validate([
            'id_provinsi' => 'required|exists:provinsi,id',
            'nama_kabupaten_kota' => 'required'
        ]);
        
        KabupatenKota::create($request->all());
        return redirect()->route('wilayah.index')->with('success', 'Kabupaten/Kota berhasil ditambahkan');
    }

    public function updateKabupaten(Request $request, KabupatenKota $kabupaten)
    {
        $request->validate([
            'id_provinsi' => 'required|exists:provinsi,id',
            'nama_kabupaten_kota' => 'required'
        ]);
        
        $kabupaten->update($request->all());
        return redirect()->route('wilayah.index')->with('success', 'Kabupaten/Kota berhasil diperbarui');
    }

    public function destroyKabupaten(KabupatenKota $kabupaten)
    {
        $kabupaten->delete();
        return redirect()->route('wilayah.index')->with('success', 'Kabupaten/Kota berhasil dihapus');
    }
}