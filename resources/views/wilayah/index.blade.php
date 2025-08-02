@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <!-- Tab Navigation -->
    <ul class="nav nav-tabs" id="wilayahTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="provinsi-tab" data-bs-toggle="tab" data-bs-target="#provinsi" type="button" role="tab">Provinsi</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="kabupaten-tab" data-bs-toggle="tab" data-bs-target="#kabupaten" type="button" role="tab">Kabupaten/Kota</button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content" id="wilayahTabsContent">
        <!-- Provinsi Tab -->
        <div class="tab-pane fade show active" id="provinsi" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Data Provinsi</h3>
                    <button class="btn btn-primary" onclick="showProvinsiModal('create')">
                        <i class="fas fa-plus"></i> Tambah Provinsi
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Provinsi</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($provinsi as $key => $prov)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>{{ $prov->nama_provinsi }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="showProvinsiModal('edit', {{ $prov->id_provinsi }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDeleteProvinsi({{ $prov->id_provinsi }})">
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

        <!-- Kabupaten/Kota Tab -->
        <div class="tab-pane fade" id="kabupaten" role="tabpanel">
            <div class="card mt-3">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Data Kabupaten/Kota</h3>
                    <button class="btn btn-primary" onclick="showKabupatenModal('create')">
                        <i class="fas fa-plus"></i> Tambah Kabupaten/Kota
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Provinsi</th>
                                    <th>Nama Kabupaten/Kota</th>
                                    <th>Jenis</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($kabupaten as $key => $kab)
                                <tr>
                                    <td>{{ $key+1 }}</td>
                                    <td>{{ $kab->provinsi->nama_provinsi }}</td>
                                    <td>{{ $kab->nama_kabupaten_kota }}</td>
                                    <td>{{ $kab->is_kota ? 'Kota' : 'Kabupaten' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" onclick="showKabupatenModal('edit', {{ $kab->id_kabupaten_kota }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button class="btn btn-sm btn-danger" onclick="confirmDeleteKabupaten({{ $kab->id_kabupaten_kota }})">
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
    </div>
</div>

<!-- Modal untuk Provinsi -->
<div class="modal fade" id="provinsiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="provinsiModalTitle">Tambah Provinsi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="provinsiForm">
                @csrf
                <input type="hidden" name="id_provinsi" id="id_provinsi">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Provinsi</label>
                        <input type="text" class="form-control" name="nama_provinsi" id="nama_provinsi" required>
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

<!-- Modal untuk Kabupaten/Kota -->
<div class="modal fade" id="kabupatenModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="kabupatenModalTitle">Tambah Kabupaten/Kota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="kabupatenForm">
                @csrf
                <input type="hidden" name="id_kabupaten_kota" id="id_kabupaten_kota">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Provinsi</label>
                        <select class="form-select" name="id_provinsi" id="id_provinsi" required>
                            <option value="">Pilih Provinsi</option>
                            @foreach($provinsi as $prov)
                            <option value="{{ $prov->id_provinsi }}">{{ $prov->nama_provinsi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Kabupaten/Kota</label>
                        <input type="text" class="form-control" name="nama_kabupaten_kota" id="nama_kabupaten_kota" required>
                    </div>
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" name="is_kota" id="is_kota" value="1">
                        <label class="form-check-label">Kota (centang jika ini adalah kota)</label>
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
    // Fungsi untuk Provinsi
    function showProvinsiModal(action, id = null) {
        const modal = new bootstrap.Modal(document.getElementById('provinsiModal'));
        const form = document.getElementById('provinsiForm');
        
        if (action === 'create') {
            document.getElementById('provinsiModalTitle').textContent = 'Tambah Provinsi';
            form.reset();
            form.action = "{{ route('provinsi.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('provinsiModalTitle').textContent = 'Edit Provinsi';
            fetch(`/provinsi/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id_provinsi').value = data.id_provinsi;
                    document.getElementById('nama_provinsi').value = data.nama_provinsi;
                    
                    form.action = `/provinsi/${data.id_provinsi}`;
                    form.method = "POST";
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    function confirmDeleteProvinsi(id) {
        if (confirm('Apakah Anda yakin ingin menghapus provinsi ini?')) {
            fetch(`/provinsi/${id}`, {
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

    // Fungsi untuk Kabupaten/Kota
    function showKabupatenModal(action, id = null) {
        const modal = new bootstrap.Modal(document.getElementById('kabupatenModal'));
        const form = document.getElementById('kabupatenForm');
        
        if (action === 'create') {
            document.getElementById('kabupatenModalTitle').textContent = 'Tambah Kabupaten/Kota';
            form.reset();
            form.action = "{{ route('kabupaten.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('kabupatenModalTitle').textContent = 'Edit Kabupaten/Kota';
            fetch(`/kabupaten/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id_kabupaten_kota').value = data.id_kabupaten_kota;
                    document.getElementById('id_provinsi').value = data.id_provinsi;
                    document.getElementById('nama_kabupaten_kota').value = data.nama_kabupaten_kota;
                    document.getElementById('is_kota').checked = data.is_kota;
                    
                    form.action = `/kabupaten/${data.id_kabupaten_kota}`;
                    form.method = "POST";
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    function confirmDeleteKabupaten(id) {
        if (confirm('Apakah Anda yakin ingin menghapus kabupaten/kota ini?')) {
            fetch(`/kabupaten/${id}`, {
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

    // Handle form submit untuk provinsi
    document.getElementById('provinsiForm').addEventListener('submit', function(e) {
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

    // Handle form submit untuk kabupaten
    document.getElementById('kabupatenForm').addEventListener('submit', function(e) {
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
</script>
@endpush