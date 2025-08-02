@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Pasien</h3>
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Pasien
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. RM</th>
                            <th>NIK</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Usia</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pasien as $key => $patient)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $patient->no_rekam_medis }}</td>
                            <td>{{ $patient->nik }}</td>
                            <td>{{ $patient->nama_lengkap }}</td>
                            <td>{{ $patient->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                            <td>{{ \Carbon\Carbon::parse($patient->tanggal_lahir)->age }} tahun</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $patient->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $patient->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>                                
                                <a href="{{ route('pasien.show', $patient) }}" class="btn btn-info">
                                    <i class="fas fa-eye"></i>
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
<div class="modal fade" id="pasienModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Pasien</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="pasienForm">
                @csrf
                <input type="hidden" name="id" id="id">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">No. Rekam Medis</label>
                                <input type="text" class="form-control" name="no_rekam_medis" id="no_rekam_medis" required>
                            </div>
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
                                <select class="form-select" name="id_provinsi" id="id_provinsi" onchange="getKabupaten(this.value)">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach($provinsi as $prov)
                                        <option value="{{ $prov->id }}">{{ $prov->nama_provinsi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Kabupaten/Kota</label>
                                <select class="form-select" name="id_kabupaten_kota" id="id_kabupaten_kota">
                                    <option value="">Pilih Kabupaten/Kota</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Alamat</label>
                                <textarea class="form-control" name="alamat" id="alamat" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" class="form-control" name="nomor_telepon" id="nomor_telepon">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Golongan Darah</label>
                                <select class="form-select" name="golongan_darah" id="golongan_darah">
                                    <option value="">Pilih Golongan Darah</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="AB">AB</option>
                                    <option value="O">O</option>
                                </select>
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
        const modal = new bootstrap.Modal(document.getElementById('pasienModal'));
        const form = document.getElementById('pasienForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Pasien';
            form.reset();
            form.action = "{{ route('pasien.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Pasien';
            fetch(`/pasien/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id').value = data.id;
                    document.getElementById('no_rekam_medis').value = data.no_rekam_medis;
                    document.getElementById('nik').value = data.nik;
                    document.getElementById('nama_lengkap').value = data.nama_lengkap;
                    document.getElementById('jenis_kelamin').value = data.jenis_kelamin;
                    document.getElementById('tanggal_lahir').value = data.tanggal_lahir;
                    document.getElementById('id_provinsi').value = data.id_provinsi;
                    document.getElementById('alamat').value = data.alamat;
                    document.getElementById('nomor_telepon').value = data.nomor_telepon;
                    document.getElementById('golongan_darah').value = data.golongan_darah;
                    
                    // Load kabupaten based on selected provinsi
                    getKabupaten(data.id_provinsi, data.id_kabupaten_kota);
                    
                    form.action = `/pasien/${data.id}`;
                    form.method = "POST";
                    // Tambahkan method spoofing untuk PUT
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Get kabupaten by provinsi
    function getKabupaten(provinsi_id, selected_kabupaten = null) {
        fetch(`/pasien/kabupaten/${provinsi_id}`)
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
    document.getElementById('pasienForm').addEventListener('submit', function(e) {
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
            fetch(`/pasien/${id}`, {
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