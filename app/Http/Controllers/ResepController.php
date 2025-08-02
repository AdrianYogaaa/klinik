<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\Kunjungan;
use App\Models\Obat;
use Illuminate\Http\Request;

class ResepController extends Controller
{
    public function index()
    {
        $resep = Resep::with(['kunjungan.pasien', 'obat', 'dokter'])->get();
        $kunjungan = Kunjungan::with('pasien')->get();
        $obat = Obat::where('aktif', true)->get();
        
        return view('resep.index', compact('resep', 'kunjungan', 'obat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kunjungan' => 'required|exists:kunjungan,id',
            'id_obat' => 'required|exists:obat,id',
            'jumlah' => 'required|numeric|min:1',
            'dosis' => 'required',
        ]);

        // Get dokter from kunjungan
        $kunjungan = Kunjungan::find($request->id_kunjungan);
        
        $data = $request->all();
        $data['diresepkan_oleh'] = $kunjungan->id_dokter;
        
        Resep::create($data);

        return response()->json(['success' => 'Resep berhasil ditambahkan']);
    }

    public function show($id)
    {
        $resep = Resep::with(['kunjungan.pasien', 'obat'])->findOrFail($id);
        return response()->json($resep);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_kunjungan' => 'required|exists:kunjungan,id',
            'id_obat' => 'required|exists:obat,id',
            'jumlah' => 'required|numeric|min:1',
            'dosis' => 'required',
        ]);

        $resep = Resep::findOrFail($id);
        $resep->update($request->all());

        return response()->json(['success' => 'Resep berhasil diperbarui']);
    }

    public function destroy($id)
    {
        Resep::findOrFail($id)->delete();
        return response()->json(['success' => 'Resep berhasil dihapus']);
    }
}