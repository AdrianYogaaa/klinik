@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('title', $title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0">Dashboard Admin</h1>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-primary">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Pasien</h3>
                    <p>{{ $total_pasien }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-success">
                <div class="stat-icon">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="stat-info">
                    <h3>Kunjungan Hari Ini</h3>
                    <p>{{ $kunjungan_hari_ini }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-warning">
                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Pendapatan</h3>
                    <p>Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-info">
                <div class="stat-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Dokter</h3>
                    <p>{{ $total_dokter }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2>Aktivitas Terakhir</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Pasien</th>
                                    <th>Jenis Kunjungan</th>
                                    <th>Keluhan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($aktivitas_terakhir as $kunjungan)
                                <tr>
                                    <td>
                                        @if(!empty($kunjungan->tanggal_kunjungan))
                                            {{ date('d/m/Y H:i', strtotime($kunjungan->tanggal_kunjungan)) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $kunjungan->pasien->nama_lengkap }}</td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $kunjungan->jenisKunjungan->warna_label }}">
                                            {{ $kunjungan->jenisKunjungan->nama_jenis }}
                                        </span>
                                    </td>
                                    <td>{{ Str::limit($kunjungan->keluhan, 50) }}</td>
                                    <td>
                                        @if($kunjungan->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($kunjungan->status == 'diproses')
                                            <span class="badge bg-info">Diproses</span>
                                        @else
                                            <span class="badge bg-warning">Terdaftar</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">Tidak ada data kunjungan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection