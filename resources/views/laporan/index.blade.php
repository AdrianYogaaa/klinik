@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h3>Laporan Klinik</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('laporan.filter') }}" method="POST" class="mb-4">
                @csrf
                <div class="row">
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" name="start_date" value="{{ $startDate->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" name="end_date" value="{{ $endDate->format('Y-m-d') }}" required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary">Filter</button>
                    </div>
                </div>
            </form>

            <div class="row">
                <div class="col-md-4">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Kunjungan</h5>
                            <h2 class="card-text">{{ $kunjungan }}</h2>
                            <p class="card-text">
                                {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Pendapatan</h5>
                            <h2 class="card-text">Rp {{ number_format($pendapatan, 0, ',', '.') }}</h2>
                            <p class="card-text">
                                {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card bg-info text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Pembayaran</h5>
                            <h2 class="card-text">Rp {{ number_format($pembayaran, 0, ',', '.') }}</h2>
                            <p class="card-text">
                                {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Kunjungan Terakhir</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Pasien</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(Kunjungan::with('pasien')->latest()->take(5)->get() as $key => $visit)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>{{ $visit->pasien->nama_lengkap }}</td>
                                            <td>{{ $visit->tanggal_kunjungan->format('d M Y H:i') }}</td>
                                            <td>
                                                @if($visit->status == 'selesai')
                                                    <span class="badge bg-success">Selesai</span>
                                                @elseif($visit->status == 'diproses')
                                                    <span class="badge bg-warning">Diproses</span>
                                                @else
                                                    <span class="badge bg-info">Terdaftar</span>
                                                @endif
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5>Pembayaran Terakhir</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>No. Tagihan</th>
                                            <th>Jumlah</th>
                                            <th>Metode</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(Pembayaran::with('tagihan')->latest()->take(5)->get() as $key => $payment)
                                        <tr>
                                            <td>{{ $key+1 }}</td>
                                            <td>{{ $payment->tagihan->no_tagihan }}</td>
                                            <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                                            <td>{{ ucfirst($payment->metode_pembayaran) }}</td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection