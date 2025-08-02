@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header bg-primary text-white">
            <h3 class="mb-0">Detail Pasien</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="info-box">
                        <h5><i class="fas fa-id-card"></i> Informasi Umum</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">No. Rekam Medis</th>
                                <td>{{ $pasien->no_rekam_medis }}</td>
                            </tr>
                            <tr>
                                <th>NIK</th>
                                <td>{{ $pasien->nik }}</td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td>{{ $pasien->nama_lengkap }}</td>
                            </tr>
                            <tr>
                                <th>Jenis Kelamin</th>
                                <td>{{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            </tr>
                            <tr>
                                <th>Tanggal Lahir</th>
                                <td>{{ $pasien->tanggal_lahir->format('d/m/Y') }} ({{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->age }} tahun)</td>
                            </tr>
                        </table>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="info-box">
                        <h5><i class="fas fa-map-marker-alt"></i> Informasi Alamat</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">Alamat</th>
                                <td>{{ $pasien->alamat }}</td>
                            </tr>
                            <tr>
                                <th>Provinsi</th>
                                <td>{{ $pasien->provinsi->nama_provinsi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Kabupaten/Kota</th>
                                <td>{{ $pasien->kabupatenKota->nama_kabupaten_kota ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Nomor Telepon</th>
                                <td>{{ $pasien->nomor_telepon ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th>Golongan Darah</th>
                                <td>{{ $pasien->golongan_darah ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('pasien.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
                <a href="{{ route('pasien.edit', $pasien->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    .info-box {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 5px;
        margin-bottom: 20px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    .info-box h5 {
        color: #007bff;
        border-bottom: 1px solid #dee2e6;
        padding-bottom: 10px;
        margin-bottom: 15px;
    }
</style>
@endsection