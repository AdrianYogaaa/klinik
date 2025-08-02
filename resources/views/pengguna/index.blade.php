@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Pengguna</h3>
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Pengguna
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama</th>
                            <th>Peran</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pengguna as $key => $user)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $user->username }}</td>
                            <td>{{ $user->pegawai->nama_lengkap ?? '-' }}</td>
                            <td>{{ $user->peran->nama_peran }}</td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-danger' }}">
                                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $user->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $user->id }})">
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
<div class="modal fade" id="penggunaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Pengguna</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="penggunaForm">
                @csrf
                <input type="hidden" name="id" id="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" name="username" id="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" class="form-control" name="password" id="password">
                        <small class="text-muted">Kosongkan jika tidak ingin mengubah</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Pegawai</label>
                        <select class="form-select" name="pegawai_id" id="pegawai_id" required>
                            <option value="">Pilih Pegawai</option>
                            @foreach($pegawai as $emp)
                                <option value="{{ $emp->id }}">{{ $emp->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Peran</label>
                        <select class="form-select" name="peran_id" id="peran_id" required>
                            @foreach($peran as $role)
                                <option value="{{ $role->id }}">{{ $role->nama_peran }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" checked>
                        <label class="form-check-label">Aktif</label>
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
        const modal = new bootstrap.Modal(document.getElementById('penggunaModal'));
        const form = document.getElementById('penggunaForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Pengguna';
            form.reset();
            form.action = "{{ route('pengguna.store') }}";
            form.method = "POST";
            document.getElementById('password').required = true;
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Pengguna';
            fetch(`/pengguna/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id').value = data.id;
                    document.getElementById('username').value = data.username;
                    document.getElementById('pegawai_id').value = data.pegawai_id;
                    document.getElementById('peran_id').value = data.peran_id;
                    document.getElementById('is_active').checked = data.is_active;
                    form.action = `/pengguna/${data.id}`;
                    form.method = "POST";
                    // Tambahkan method spoofing untuk PUT
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Handle form submit
    document.getElementById('penggunaForm').addEventListener('submit', function(e) {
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
            fetch(`/pengguna/${id}`, {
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