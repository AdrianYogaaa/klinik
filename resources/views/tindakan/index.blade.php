@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Tindakan</h3>
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Tindakan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Tindakan</th>
                            <th>Deskripsi</th>
                            <th>Tarif</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tindakan as $key => $action)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $action->kode_layanan }}</td>
                            <td>{{ $action->nama_layanan }}</td>
                            <td>{{ Str::limit($action->deskripsi, 50) }}</td>
                            <td>Rp {{ number_format($action->tarif, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $action->aktif ? 'bg-success' : 'bg-danger' }}">
                                    {{ $action->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $action->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $action->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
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
<div class="modal fade" id="tindakanModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Tindakan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="tindakanForm">
                @csrf
                <input type="hidden" name="id" id="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Kode Layanan</label>
                                <input type="text" class="form-control" name="kode_layanan" id="kode_layanan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Layanan</label>
                                <input type="text" class="form-control" name="nama_layanan" id="nama_layanan" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tarif</label>
                                <input type="number" class="form-control" name="tarif" id="tarif" required>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="aktif" id="aktif" value="1" checked>
                                <label class="form-check-label">Aktif</label>
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3"></textarea>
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
        const modal = new bootstrap.Modal(document.getElementById('tindakanModal'));
        const form = document.getElementById('tindakanForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Tindakan';
            form.reset();
            form.action = "{{ route('tindakan.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Tindakan';
            fetch(`/tindakan/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id').value = data.id;
                    document.getElementById('kode_layanan').value = data.kode_layanan;
                    document.getElementById('nama_layanan').value = data.nama_layanan;
                    document.getElementById('deskripsi').value = data.deskripsi;
                    document.getElementById('tarif').value = data.tarif;
                    document.getElementById('aktif').checked = data.aktif;
                    
                    form.action = `/tindakan/${data.id}`;
                    form.method = "POST";
                    // Tambahkan method spoofing untuk PUT
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Handle form submit
    document.getElementById('tindakanForm').addEventListener('submit', function(e) {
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
        if (confirm('Apakah Anda yakin ingin menghapus?')) {
            fetch(`/tindakan/${id}`, {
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