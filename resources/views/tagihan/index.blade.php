@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Tagihan</h3>
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Tagihan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No Tagihan</th>
                            <th>Pasien</th>
                            <th>Tanggal</th>
                            <th>Total Tagihan</th>
                            <th>Dibayar</th>
                            <th>Sisa</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tagihan as $key => $bill)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $bill->no_tagihan }}</td>
                            <td>{{ $bill->kunjungan->pasien->nama_lengkap }}</td>
                            <td>{{ \Carbon\Carbon::parse($bill->tanggal_tagihan)->format('d/m/Y') }}</td>
                            <td>Rp {{ number_format($bill->total_tagihan, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($bill->total_dibayar, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($bill->sisa_tagihan, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $bill->status == 'lunas' ? 'bg-success' : ($bill->status == 'sebagian' ? 'bg-warning' : 'bg-danger') }}">
                                    {{ ucfirst($bill->status) }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $bill->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $bill->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                <a href="{{ route('pembayaran.index', ['tagihan_id' => $bill->id]) }}" class="btn btn-sm btn-info">
                                    <i class="fas fa-money-bill-wave"></i>
                                </a>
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
<div class="modal fade" id="tagihanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Tagihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tagihanForm">
                @csrf
                <input type="hidden" name="id" id="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kunjungan</label>
                                <select class="form-select" name="id_kunjungan" id="id_kunjungan" required>
                                    <option value="">Pilih Kunjungan</option>
                                    @foreach($kunjungan as $visit)
                                        <option value="{{ $visit->id }}">RM-{{ $visit->pasien->no_rekam_medis }} - {{ $visit->pasien->nama_lengkap }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">No Tagihan</label>
                                <input type="text" class="form-control" name="no_tagihan" id="no_tagihan" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Tagihan</label>
                                <input type="datetime-local" class="form-control" name="tanggal_tagihan" id="tanggal_tagihan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Diskon</label>
                                <input type="number" class="form-control" name="diskon" id="diskon" value="0">
                            </div>
                        </div>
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
        const modal = new bootstrap.Modal(document.getElementById('tagihanModal'));
        const form = document.getElementById('tagihanForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Tagihan';
            form.reset();
            form.action = "{{ route('tagihan.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Tagihan';
            fetch(`/tagihan/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id').value = data.id;
                    document.getElementById('no_tagihan').value = data.no_tagihan;
                    document.getElementById('id_kunjungan').value = data.id_kunjungan;
                    document.getElementById('diskon').value = data.diskon;
                    document.getElementById('catatan').value = data.catatan;
                    document.getElementById('tanggal_tagihan').value = data.tanggal_tagihan.replace(' ', 'T');
                    
                    form.action = `/tagihan/${data.id}`;
                    form.method = "POST";
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Handle form submit
    document.getElementById('tagihanForm').addEventListener('submit', function(e) {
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
        if (confirm('Apakah Anda yakin ingin menghapus tagihan ini?')) {
            fetch(`/tagihan/${id}`, {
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