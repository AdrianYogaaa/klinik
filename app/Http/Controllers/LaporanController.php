<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Tagihan;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $startDate = $today->copy()->startOfMonth();
        $endDate = $today->copy()->endOfMonth();
        
        $kunjungan = Kunjungan::whereBetween('tanggal_kunjungan', [$startDate, $endDate])->count();
        $pendapatan = Tagihan::whereBetween('tanggal_tagihan', [$startDate, $endDate])->sum('total_tagihan');
        $pembayaran = Pembayaran::whereBetween('tanggal_pembayaran', [$startDate, $endDate])->sum('jumlah');
        
        return view('laporan.index', compact('kunjungan', 'pendapatan', 'pembayaran', 'startDate', 'endDate'));
    }

    public function filter(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date'
        ]);
        
        $startDate = Carbon::parse($request->start_date)->startOfDay();
        $endDate = Carbon::parse($request->end_date)->endOfDay();
        
        $kunjungan = Kunjungan::whereBetween('tanggal_kunjungan', [$startDate, $endDate])->count();
        $pendapatan = Tagihan::whereBetween('tanggal_tagihan', [$startDate, $endDate])->sum('total_tagihan');
        $pembayaran = Pembayaran::whereBetween('tanggal_pembayaran', [$startDate, $endDate])->sum('jumlah');
        
        return view('laporan.index', compact('kunjungan', 'pendapatan', 'pembayaran', 'startDate', 'endDate'));
    }
}