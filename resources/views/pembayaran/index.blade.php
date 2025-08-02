@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Pembayaran</h3>
            @if(request()->has('tagihan_id'))
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Pembayaran
            </button>
            @endif
        </div>
        <div class="card-body">
            @if(request()->has('tagihan_id'))
            <div class="alert alert-info">
                Menampilkan pembayaran untuk Tagihan: {{ $tagihan->no_tagihan }} - {{ $tagihan->kunjungan->pasien->nama_lengkap }}
                <a href="{{ route('pembayaran.index') }}" class="float-end">Lihat Semua Pembayaran</a>
            </div>
            @endif
            
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Tagihan</th>
                            <th>Pasien</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pembayaran as $key => $payment)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $payment->tagihan->no_tagihan }}</td>
                            <td>{{ $payment->tagihan->kunjungan->pasien->nama_lengkap }}</td>
                            <td>{{ \Carbon\Carbon::parse($payment->tanggal_pembayaran)->format('d/m/Y H:i') }}</td>
                            <td>Rp {{ number_format($payment->jumlah, 0, ',', '.') }}</td>
                            <td>{{ ucfirst($payment->metode_pembayaran) }}</td>
                            <td>{{ $payment->petugas->nama_lengkap }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $payment->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $payment->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @if($payment->bukti_pembayaran)
                                <a href="{{ asset('storage/'.$payment->bukti_pembayaran) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-image"></i>
                                </a>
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

<!-- Modal untuk Create/Edit -->
<div class="modal fade" id="pembayaranModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Pembayaran</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="pembayaranForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="id" id="id">
                <input type="hidden" name="id_tagihan" id="id_tagihan" value="{{ request()->has('tagihan_id') ? request('tagihan_id') : '' }}">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Jumlah Pembayaran</label>
                        <input type="number" class="form-control" name="jumlah" id="jumlah" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Metode Pembayaran</label>
                        <select class="form-select" name="metode_pembayaran" id="metode_pembayaran" required>
                            <option value="tunai">Tunai</option>
                            <option value="debit">Kartu Debit</option>
                            <option value="kredit">Kartu Kredit</option>
                            <option value="transfer">Transfer Bank</option>
                            <option value="bpjs">BPJS</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bukti Pembayaran</label>
                        <input type="file" class="form-control" name="bukti_pembayaran" id="bukti_pembayaran">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan</label>
                        <textarea class="form-control" name="catatan" id="catatan" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tampilkan modal
    function showModal(action, id = null) {
        const modal = new bootstrap.Modal(document.getElementById('pembayaranModal'));
        const form = document.getElementById('pembayaranForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Pembayaran';
            form.reset();
            form.action = "{{ route('pembayaran.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Pembayaran';
            fetch(`/pembayaran/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id').value = data.id;
                    document.getElementById('id_tagihan').value = data.id_tagihan;
                    document.getElementById('jumlah').value = data.jumlah;
                    document.getElementById('metode_pembayaran').value = data.metode_pembayaran;
                    document.getElementById('catatan').value = data.catatan;
                    
                    form.action = `/pembayaran/${data.id}`;
                    form.method = "POST";
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Handle form submit
    document.getElementById('pembayaranForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        const url = this.action;
        const method = this.method;
        
        fetch(url, {
            method: method,
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert(data.success);
                window.location.reload();
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // Konfirmasi hapus
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus pembayaran ini?')) {
            fetch(`/pembayaran/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.success);
                    window.location.reload();
                }
            });
        }
    }
</script>
@endpush