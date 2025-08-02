@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0">Dashboard Kasir</h1>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-primary">
                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <div class="stat-info">
                    <h3>Tagihan Hari Ini</h3>
                    <p>{{ $tagihan_hari_ini }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-success">
                <div class="stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Lunas</h3>
                    <p>{{ $lunas }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-warning">
                <div class="stat-icon">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="stat-info">
                    <h3>Belum Lunas</h3>
                    <p>{{ $belum_lunas }}</p>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="stat-card bg-info">
                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Pendapatan</h3>
                    <p>Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Tagihan Terakhir -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h2>Tagihan Terakhir</h2>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No Tagihan</th>
                                    <th>Nama Pasien</th>
                                    <th>Tanggal</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($tagihan_terakhir as $tagihan)
                                <tr>
                                    <td>{{ $tagihan->no_tagihan }}</td>
                                    <td>{{ $tagihan->kunjungan->pasien->nama_lengkap }}</td>
                                    <td>{{ \Carbon\Carbon::parse($tagihan->tanggal_tagihan)->format('d/m/Y') }}</td>
                                    <td>Rp {{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</td>
                                    <td>
                                        @if($tagihan->status == 'lunas')
                                            <span class="badge bg-success">Lunas</span>
                                        @elseif($tagihan->status == 'sebagian')
                                            <span class="badge bg-warning">Sebagian</span>
                                        @else
                                            <span class="badge bg-danger">Belum Lunas</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="#" class="btn btn-sm btn-primary" title="Proses Pembayaran">
                                                <i class="bi bi-cash"></i>
                                            </a>
                                            <a href="#" class="btn btn-sm btn-info" title="Cetak Tagihan">
                                                <i class="bi bi-printer"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada data tagihan</td>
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