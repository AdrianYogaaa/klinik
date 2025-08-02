@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Kunjungan</h3>
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Kunjungan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>No. RM</th>
                            <th>Nama Pasien</th>
                            <th>Jenis Kunjungan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Dokter</th>
                            <th>Petugas</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kunjungan as $key => $visit)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $visit->pasien->no_rekam_medis }}</td>
                            <td>{{ $visit->pasien->nama_lengkap }}</td>
                            <td>
                                <span class="badge" style="background-color: {{ $visit->jenis->warna_label ?? '#6c757d' }}">
                                    {{ $visit->jeniskunjungan->nama_jenis }}
                                    @if($visit->jeniskunjungan->is_bpjs)
                                        (BPJS)
                                    @endif
                                </span>
                            </td>
                            <td>{{ date('d/m/Y H:i', strtotime($visit->tanggal_kunjungan)) }}</td>
                            <td>
                                @php
                                    $badgeClass = [
                                        'terdaftar' => 'bg-primary',
                                        'diproses' => 'bg-warning text-dark',
                                        'selesai' => 'bg-success',
                                        'batal' => 'bg-danger'
                                    ][$visit->status] ?? 'bg-secondary';
                                @endphp
                                <span class="badge {{ $badgeClass }}">
                                    {{ ucfirst($visit->status) }}
                                </span>
                            </td>
                            <td>{{ $visit->dokter->nama_lengkap ?? '-' }}</td>
                            <td>{{ $visit->petugas->nama_lengkap ?? '-' }}</td>
                            <td>
                                <button class="btn btn-sm btn-info" onclick="showDetailModal({{ $visit->id_kunjungan }})">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $visit->id_kunjungan }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $visit->id_kunjungan }})">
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
<div class="modal fade" id="kunjunganModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Kunjungan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="kunjunganForm">
                @csrf
                <input type="hidden" name="id_kunjungan" id="id_kunjungan">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Pasien *</label>
                                <select class="form-select" name="id_pasien" id="id_pasien" required>
                                    <option value="">Pilih Pasien</option>
                                    @foreach($pasien as $patient)
                                    <option value="{{ $patient->id_pasien }}">{{ $patient->no_rekam_medis }} - {{ $patient->nama_lengkap }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Jenis Kunjungan *</label>
                                <select class="form-select" name="id_jenis_kunjungan" id="id_jenis_kunjungan" required>
                                    <option value="">Pilih Jenis Kunjungan</option>
                                    @foreach($jenis_kunjungan as $type)
                                    <option value="{{ $type->id_jenis_kunjungan }}" data-isbpjs="{{ $type->is_bpjs ? '1' : '0' }}">
                                        {{ $type->nama_jenis }} {{ $type->is_bpjs ? '(BPJS)' : '' }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Tanggal Kunjungan *</label>
                                <input type="datetime-local" class="form-control" name="tanggal_kunjungan" id="tanggal_kunjungan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Keluhan</label>
                                <textarea class="form-control" name="keluhan" id="keluhan" rows="3"></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3 bpjs-field" style="display: none;">
                                <label class="form-label">No. BPJS</label>
                                <input type="text" class="form-control" name="no_bpjs" id="no_bpjs">
                            </div>
                            <div class="mb-3 bpjs-field" style="display: none;">
                                <label class="form-label">No. Rujukan</label>
                                <input type="text" class="form-control" name="no_rujukan" id="no_rujukan">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Dokter *</label>
                                <select class="form-select" name="id_dokter" id="id_dokter" required>
                                    <option value="">Pilih Dokter</option>
                                    @foreach($dokter as $doctor)
                                    <option value="{{ $doctor->id_pegawai }}">{{ $doctor->nama_lengkap }} ({{ $doctor->spesialisasi }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Petugas Pendaftar *</label>
                                <select class="form-select" name="didaftarkan_oleh" id="didaftarkan_oleh" required>
                                    <option value="">Pilih Petugas</option>
                                    @foreach($petugas as $staff)
                                    <option value="{{ $staff->id_pegawai }}">{{ $staff->nama_lengkap }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Status *</label>
                                <select class="form-select" name="status" id="status" required>
                                    <option value="terdaftar">Terdaftar</option>
                                    <option value="diproses">Diproses</option>
                                    <option value="selesai">Selesai</option>
                                    <option value="batal">Batal</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Penjamin</label>
                                <input type="text" class="form-control" name="penjamin" id="penjamin">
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

<!-- Modal untuk Detail -->
<div class="modal fade" id="detailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Kunjungan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="detailContent">
                <!-- Detail akan diisi oleh JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tampilkan modal
    function showModal(action, id = null) {
        const modal = new bootstrap.Modal(document.getElementById('kunjunganModal'));
        const form = document.getElementById('kunjunganForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Kunjungan';
            form.reset();
            form.action = "{{ route('kunjungan.store') }}";
            form.method = "POST";
            document.getElementById('tanggal_kunjungan').value = new Date().toISOString().slice(0, 16);
            document.getElementById('status').value = 'terdaftar';
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Kunjungan';
            fetch(`/kunjungan/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id_kunjungan').value = data.id_kunjungan;
                    document.getElementById('id_pasien').value = data.id_pasien;
                    document.getElementById('id_jenis_kunjungan').value = data.id_jenis_kunjungan;
                    document.getElementById('tanggal_kunjungan').value = data.tanggal_kunjungan.replace(' ', 'T');
                    document.getElementById('keluhan').value = data.keluhan;
                    document.getElementById('status').value = data.status;
                    document.getElementById('id_dokter').value = data.id_dokter;
                    document.getElementById('didaftarkan_oleh').value = data.didaftarkan_oleh;
                    document.getElementById('no_bpjs').value = data.no_bpjs || '';
                    document.getElementById('no_rujukan').value = data.no_rujukan || '';
                    document.getElementById('penjamin').value = data.penjamin || '';
                    
                    // Tampilkan field BPJS jika jenis kunjungan BPJS
                    toggleBpjsFields(data.id_jenis_kunjungan);
                    
                    form.action = `/kunjungan/${data.id_kunjungan}`;
                    form.method = "POST";
                    // Tambahkan method spoofing untuk PUT
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Toggle BPJS fields berdasarkan jenis kunjungan
    document.getElementById('id_jenis_kunjungan').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        const isBpjs = selectedOption.getAttribute('data-isbpjs') === '1';
        
        const bpjsFields = document.querySelectorAll('.bpjs-field');
        bpjsFields.forEach(field => {
            field.style.display = isBpjs ? 'block' : 'none';
        });
        
        if (isBpjs) {
            document.getElementById('no_bpjs').setAttribute('required', '');
            document.getElementById('no_rujukan').setAttribute('required', '');
        } else {
            document.getElementById('no_bpjs').removeAttribute('required');
            document.getElementById('no_rujukan').removeAttribute('required');
        }
    });

    // Tampilkan modal detail
    function showDetailModal(id) {
        const modal = new bootstrap.Modal(document.getElementById('detailModal'));
        const content = document.getElementById('detailContent');
        
        fetch(`/kunjungan/${id}/detail`)
            .then(response => response.json())
            .then(data => {
                let html = `
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Pasien</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">No. RM</th>
                                    <td>${data.pasien.no_rekam_medis}</td>
                                </tr>
                                <tr>
                                    <th>Nama Pasien</th>
                                    <td>${data.pasien.nama_lengkap}</td>
                                </tr>
                                <tr>
                                    <th>NIK</th>
                                    <td>${data.pasien.nik || '-'}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Lahir</th>
                                    <td>${new Date(data.pasien.tanggal_lahir).toLocaleDateString()}</td>
                                </tr>
                            </table>
                            
                            <h5 class="mt-4">Informasi Kunjungan</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th width="30%">Jenis Kunjungan</th>
                                    <td>
                                        <span class="badge" style="background-color: ${data.jenis.warna_label}">
                                            ${data.jenis.nama_jenis} ${data.jenis.is_bpjs ? '(BPJS)' : ''}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tanggal Kunjungan</th>
                                    <td>${new Date(data.tanggal_kunjungan).toLocaleString()}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td><span class="badge ${getStatusBadgeClass(data.status)}">${data.status.charAt(0).toUpperCase() + data.status.slice(1)}</span></td>
                                </tr>
                                <tr>
                                    <th>Dokter</th>
                                    <td>${data.dokter.nama_lengkap}</td>
                                </tr>
                                <tr>
                                    <th>Petugas</th>
                                    <td>${data.petugas.nama_lengkap}</td>
                                </tr>
                                ${data.no_bpjs ? `<tr><th>No. BPJS</th><td>${data.no_bpjs}</td></tr>` : ''}
                                ${data.no_rujukan ? `<tr><th>No. Rujukan</th><td>${data.no_rujukan}</td></tr>` : ''}
                                ${data.penjamin ? `<tr><th>Penjamin</th><td>${data.penjamin}</td></tr>` : ''}
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Keluhan</h5>
                            <div class="mb-3 p-3 bg-light rounded">
                                ${data.keluhan || '-'}
                            </div>
                        </div>
                    </div>
                `;
                
                content.innerHTML = html;
                modal.show();
            });
    }

    function getStatusBadgeClass(status) {
        const classes = {
            'terdaftar': 'bg-primary',
            'diproses': 'bg-warning text-dark',
            'selesai': 'bg-success',
            'batal': 'bg-danger'
        };
        return classes[status] || 'bg-secondary';
    }

    // Konfirmasi hapus
    function confirmDelete(id) {
        if (confirm('Apakah Anda yakin ingin menghapus kunjungan ini?')) {
            fetch(`/kunjungan/${id}`, {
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

    // Handle form submit
    document.getElementById('kunjunganForm').addEventListener('submit', function(e) {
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
            } else if (data.errors) {
                // Tampilkan error validasi jika ada
                alert('Terjadi kesalahan: ' + Object.values(data.errors).join('\n'));
            }
        })
        .catch(error => console.error('Error:', error));
    });
</script>
@endpush