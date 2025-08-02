<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Tagihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        if(request()->has('tagihan_id')) {
            $tagihan = Tagihan::with(['kunjungan.pasien'])->findOrFail(request('tagihan_id'));
            $pembayaran = Pembayaran::with(['tagihan.kunjungan.pasien', 'petugas'])
                            ->where('id_tagihan', request('tagihan_id'))
                            ->orderBy('tanggal_pembayaran', 'desc')
                            ->get();
                            
            return view('pembayaran.index', compact('pembayaran', 'tagihan'));
        }

        $pembayaran = Pembayaran::with(['tagihan.kunjungan.pasien', 'petugas'])
                        ->orderBy('tanggal_pembayaran', 'desc')
                        ->get();
                        
        return view('pembayaran.index', compact('pembayaran'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_tagihan' => 'required|exists:tagihan,id',
            'jumlah' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:tunai,debit,kredit,transfer,bpjs',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->all();
        $data['diterima_oleh'] = auth()->user()->pegawai->id;

        if ($request->hasFile('bukti_pembayaran')) {
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        Pembayaran::create($data);

        // Update tagihan status
        $tagihan = Tagihan::find($request->id_tagihan);
        if ($tagihan->sisa_tagihan <= 0) {
            $tagihan->update(['status' => 'lunas']);
        } else {
            $tagihan->update(['status' => 'sebagian']);
        }

        return response()->json(['success' => 'Pembayaran berhasil ditambahkan']);
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with(['tagihan.kunjungan.pasien', 'petugas'])->findOrFail($id);
        return response()->json($pembayaran);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'jumlah' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:tunai,debit,kredit,transfer,bpjs',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('bukti_pembayaran')) {
            // Delete old file if exists
            if ($pembayaran->bukti_pembayaran) {
                Storage::delete('public/'.$pembayaran->bukti_pembayaran);
            }
            $data['bukti_pembayaran'] = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        $pembayaran->update($data);

        // Update tagihan status
        $tagihan = $pembayaran->tagihan;
        if ($tagihan->sisa_tagihan <= 0) {
            $tagihan->update(['status' => 'lunas']);
        } elseif ($tagihan->total_dibayar > 0) {
            $tagihan->update(['status' => 'sebagian']);
        } else {
            $tagihan->update(['status' => 'belum_lunas']);
        }

        return response()->json(['success' => 'Pembayaran berhasil diperbarui']);
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        
        // Delete file if exists
        if ($pembayaran->bukti_pembayaran) {
            Storage::delete('public/'.$pembayaran->bukti_pembayaran);
        }
        
        $pembayaran->delete();

        // Update tagihan status
        $tagihan = $pembayaran->tagihan;
        if ($tagihan->sisa_tagihan <= 0) {
            $tagihan->update(['status' => 'lunas']);
        } elseif ($tagihan->total_dibayar > 0) {
            $tagihan->update(['status' => 'sebagian']);
        } else {
            $tagihan->update(['status' => 'belum_lunas']);
        }

        return response()->json(['success' => 'Pembayaran berhasil dihapus']);
    }
}