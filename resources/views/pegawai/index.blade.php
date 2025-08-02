@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Pegawai</h3>
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Pegawai
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Jabatan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pegawai as $key => $emp)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $emp->nik }}</td>
                            <td>{{ $emp->nama_lengkap }}</td>
                            <td>{{ $emp->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ $emp->jabatan }}</td>
                            <td>
                                <span class="badge {{ $emp->aktif ? 'bg-success' : 'bg-danger' }}">
                                    {{ $emp->aktif ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $emp->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $emp->id }})">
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
<div class="modal fade" id="pegawaiModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Pegawai</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="pegawaiForm">
                @csrf
                <input type="hidden" name="id" id="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">NIK</label>
                                <input type="text" class="form-control" name="nik" id="nik" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" name="nama_lengkap" id="nama_lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kelamin</label>
                                <select class="form-select" name="jenis_kelamin" id="jenis_kelamin" required>
                                    <option value="L">Laki-laki</option>
                                    <option value="P">Perempuan</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Lahir</label>
                                <input type="date" class="form-control" name="tanggal_lahir" id="tanggal_lahir">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Provinsi</label>
                                <select class="form-select" name="id_provinsi" id="id_provinsi" required onchange="getKabupaten(this.value)">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinsi as $prov)
                                        <option value="{{ $prov->id }}">{{ $prov->nama_provinsi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kabupaten/Kota</label>
                                <select class="form-select" name="id_kabupaten_kota" id="id_kabupaten_kota" required>
                                    <option value="">Pilih Kabupaten/Kota</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" id="alamat" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="nomor_telepon" id="nomor_telepon">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jabatan</label>
                                <input type="text" class="form-control" name="jabatan" id="jabatan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Spesialisasi</label>
                                <input type="text" class="form-control" name="spesialisasi" id="spesialisasi">
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Tanggal Bergabung</label>
                                <input type="date" class="form-control" name="tanggal_bergabung" id="tanggal_bergabung">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-check mt-4 pt-3">
                                <input class="form-check-input" type="checkbox" name="aktif" id="aktif" value="1" checked>
                                <label class="form-check-label">Aktif</label>
                            </div>
                        </div>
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
        const modal = new bootstrap.Modal(document.getElementById('pegawaiModal'));
        const form = document.getElementById('pegawaiForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Pegawai';
            form.reset();
            form.action = "{{ route('pegawai.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Pegawai';
            fetch(`/pegawai/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id').value = data.id;
                    document.getElementById('nik').value = data.nik;
                    document.getElementById('nama_lengkap').value = data.nama_lengkap;
                    document.getElementById('jenis_kelamin').value = data.jenis_kelamin;
                    document.getElementById('tanggal_lahir').value = data.tanggal_lahir;
                    document.getElementById('id_provinsi').value = data.id_provinsi;
                    document.getElementById('alamat').value = data.alamat;
                    document.getElementById('nomor_telepon').value = data.nomor_telepon;
                    document.getElementById('email').value = data.email;
                    document.getElementById('jabatan').value = data.jabatan;
                    document.getElementById('spesialisasi').value = data.spesialisasi;
                    document.getElementById('tanggal_bergabung').value = data.tanggal_bergabung;
                    document.getElementById('aktif').checked = data.aktif;
                    
                    // Load kabupaten based on selected provinsi
                    getKabupaten(data.id_provinsi, data.id_kabupaten_kota);
                    
                    form.action = `/pegawai/${data.id}`;
                    form.method = "POST";
                    // Tambahkan method spoofing untuk PUT
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Get kabupaten by provinsi
    function getKabupaten(provinsi_id, selected_kabupaten = null) {
        fetch(`/pegawai/kabupaten/${provinsi_id}`)
            .then(response => response.json())
            .then(data => {
                const kabupatenSelect = document.getElementById('id_kabupaten_kota');
                kabupatenSelect.innerHTML = '<option value="">Pilih Kabupaten/Kota</option>';
                
                data.forEach(kabupaten => {
                    const option = document.createElement('option');
                    option.value = kabupaten.id;
                    option.textContent = kabupaten.nama_kabupaten_kota;
                    if (selected_kabupaten && kabupaten.id == selected_kabupaten) {
                        option.selected = true;
                    }
                    kabupatenSelect.appendChild(option);
                });
            });
    }

    // Handle form submit
    document.getElementById('pegawaiForm').addEventListener('submit', function(e) {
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
            fetch(`/pegawai/${id}`, {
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