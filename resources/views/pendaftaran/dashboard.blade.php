@extends('layouts.app')

@section('title', $title)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="mb-0">Dashboard Pendaftaran</h1>
        </div>
    </div>

    <!-- Kunjungan Hari Ini -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h2>Kunjungan Hari Ini ({{ $kunjungan_hari_ini->count() }})</h2>
                    <form method="GET" class="d-flex" style="max-width: 300px;">
                        <input type="text" class="form-control me-2" placeholder="Cari pasien..." name="search" value="{{ $search }}">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i>
                        </button>
                    </form>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Pasien</th>
                                    <th>Jenis Kunjungan</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kunjungan_hari_ini as $index => $kunjungan)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $kunjungan->pasien->nama_lengkap }}</td>
                                    <td>
                                        <span class="badge" style="background-color: {{ $kunjungan->jenisKunjungan->warna_label }}">
                                            {{ $kunjungan->jenisKunjungan->nama_jenis }}
                                        </span>
                                    </td>
                                    <td>
                                        @if(!empty($kunjungan->tanggal_kunjungan))
                                            {{ date('d/m/Y H:i', strtotime($kunjungan->tanggal_kunjungan)) }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @if($kunjungan->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($kunjungan->status == 'diproses')
                                            <span class="badge bg-info">Diproses</span>
                                        @else
                                            <span class="badge bg-warning">Terdaftar</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="#" class="btn btn-sm btn-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">Tidak ada kunjungan hari ini</td>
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