<?php

namespace App\Http\Controllers;

use App\Models\Tagihan;
use App\Models\Kunjungan;
use Illuminate\Http\Request;

class TagihanController extends Controller
{
    public function index()
    {
        $tagihan = Tagihan::with(['kunjungan.pasien'])->orderBy('tanggal_tagihan', 'desc')->get();
        $kunjungan = Kunjungan::with('pasien')->whereDoesntHave('tagihan')->get();
        
        return view('tagihan.index', compact('tagihan', 'kunjungan'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_tagihan' => 'required|unique:tagihan',
            'id_kunjungan' => 'required|exists:kunjungan,id',
            'tanggal_tagihan' => 'required|date',
            'diskon' => 'nullable|numeric'
        ]);

        Tagihan::create($request->all());

        return response()->json(['success' => 'Tagihan berhasil ditambahkan']);
    }

    public function show($id)
    {
        $tagihan = Tagihan::with(['kunjungan.pasien'])->findOrFail($id);
        return response()->json($tagihan);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'no_tagihan' => 'required|unique:tagihan,no_tagihan,'.$id,
            'id_kunjungan' => 'required|exists:kunjungan,id',
            'tanggal_tagihan' => 'required|date',
            'diskon' => 'nullable|numeric'
        ]);

        $tagihan = Tagihan::findOrFail($id);
        $tagihan->update($request->all());

        return response()->json(['success' => 'Tagihan berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $tagihan = Tagihan::findOrFail($id);
        $tagihan->delete();

        return response()->json(['success' => 'Tagihan berhasil dihapus']);
    }
}