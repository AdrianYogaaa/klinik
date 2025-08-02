<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pasien;
use App\Models\Kunjungan;
use App\Models\Pegawai;
use App\Models\Tagihan;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        
        switch ($user->peran->nama_peran) {
            case 'Admin':
                return $this->admin();
            case 'Petugas Pendaftaran':
                return $this->pendaftaran();
            case 'Dokter':
                return $this->dokter();
            case 'Kasir':
                return $this->kasir();
            default:
                abort(403, 'Unauthorized action.');
        }
    }

    public function admin()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        
        $data = [
            'total_pasien' => Pasien::count(),
            'kunjungan_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)->count(),
            'kunjungan_bulan_ini' => Kunjungan::where('tanggal_kunjungan', '>=', $startOfMonth)->count(),
            'total_dokter' => Pegawai::whereNotNull('spesialisasi')->count(),
            'total_pendapatan' => Tagihan::where('status', 'lunas')->sum('total_tagihan'),
            'pendapatan_bulan_ini' => Tagihan::where('status', 'lunas')
                ->where('tanggal_tagihan', '>=', $startOfMonth)
                ->sum('total_tagihan'),
            'aktivitas_terakhir' => Kunjungan::with(['pasien', 'jenisKunjungan'])
                ->orderBy('tanggal_kunjungan', 'desc')
                ->limit(5)
                ->get(),
            'title' => 'Admin Dashboard'
        ];

        return view('admin.dashboard', $data);
    }

    public function pendaftaran()
    {
        $today = Carbon::today();
        
        $data = [
            'total_pasien_baru' => Pasien::whereDate('dibuat_pada', $today)->count(),
            'total_pasien' => Pasien::count(),
            'kunjungan_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->with(['pasien', 'jenisKunjungan'])
                ->orderBy('tanggal_kunjungan')
                ->get(),
            'search' => '',
            'title' => 'Dashboard Pendaftaran'
        ];

        return view('pendaftaran.dashboard', $data);
    }

    public function dokter()
    {
        $user = auth()->user();
        $today = Carbon::today();
        
        $data = [
            'pasien_hari_ini' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('id_dokter', $user->pegawai->id_pegawai)
                ->count(),
            'tindakan_selesai' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('id_dokter', $user->pegawai->id_pegawai)
                ->where('status', 'selesai')
                ->count(),
            'menunggu' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('id_dokter', $user->pegawai->id_pegawai)
                ->where('status', 'terdaftar')
                ->count(),
            'antrian_pasien' => Kunjungan::whereDate('tanggal_kunjungan', $today)
                ->where('id_dokter', $user->pegawai->id_pegawai)
                ->with(['pasien', 'jenisKunjungan'])
                ->orderBy('tanggal_kunjungan')
                ->get(),
            'title' => 'Dashboard Dokter'
        ];

        return view('dokter.dashboard', $data);
    }

    public function kasir()
    {
        $today = Carbon::today();
        $startOfMonth = Carbon::now()->startOfMonth();
        
        $data = [
            'tagihan_hari_ini' => Tagihan::whereDate('tanggal_tagihan', $today)->count(),
            'lunas' => Tagihan::whereDate('tanggal_tagihan', $today)
                ->where('status', 'lunas')
                ->count(),
            'belum_lunas' => Tagihan::whereDate('tanggal_tagihan', $today)
                ->where('status', 'belum_lunas')
                ->count(),
            'total_pendapatan' => Tagihan::whereDate('tanggal_tagihan', $today)
                ->where('status', 'lunas')
                ->sum('total_tagihan'),
            'pendapatan_bulan_ini' => Tagihan::where('status', 'lunas')
                ->where('tanggal_tagihan', '>=', $startOfMonth)
                ->sum('total_tagihan'),
            'tagihan_terakhir' => Tagihan::with(['kunjungan.pasien'])
                ->orderBy('tanggal_tagihan', 'desc')
                ->limit(5)
                ->get(),
            'title' => 'Dashboard Kasir'
        ];

        return view('kasir.dashboard', $data);
    }
}