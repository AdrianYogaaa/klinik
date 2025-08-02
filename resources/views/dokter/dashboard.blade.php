@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0">Dashboard Dokter</h1>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card bg-primary">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-info">
                    <h3>Pasien Hari Ini</h3>
                    <p>{{ $pasien_hari_ini }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card bg-success">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Tindakan Selesai</h3>
                    <p>{{ $tindakan_selesai }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-4 col-md-6 mb-4">
            <div class="stat-card bg-warning">
                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-info">
                    <h3>Menunggu</h3>
                    <p>{{ $menunggu }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Antrian Pasien -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2>Antrian Pasien</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pasien</th>
                                    <th>Jenis Kunjungan</th>
                                    <th>Keluhan</th>
                                    <th>Waktu Daftar</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($antrian_pasien as $index => $kunjungan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $kunjungan->pasien->nama_lengkap }}</td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $kunjungan->jenisKunjungan->warna_label }}">
                                            {{ $kunjungan->jenisKunjungan->nama_jenis }}
                                        </span>
                                    </td>
                                    <td>{{ Str::limit($kunjungan->keluhan, 30) }}</td>
                                    <td>{{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('H:i') }}</td>
                                    <td>
                                        @if($kunjungan->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($kunjungan->status == 'diproses')
                                            <span class="badge bg-info">Diproses</span>
                                        @else
                                            <span class="badge bg-warning">Menunggu</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($kunjungan->status == 'terdaftar')
                                            <a href="#" class="btn btn-sm btn-primary">Proses</a>
                                        @elseif($kunjungan->status == 'diproses')
                                            <a href="#" class="btn btn-sm btn-success">Lanjutkan</a>
                                        @else
                                            <a href="#" class="btn btn-sm btn-secondary">Lihat</a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada antrian pasien hari ini</td>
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