@extends('layouts.app')
<link rel="icon" href="{{ asset('images/logo.png') }}" type="image/png">
@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>Data Resep</h3>
            <button class="btn btn-primary" onclick="showModal('create')">
                <i class="fas fa-plus"></i> Tambah Resep
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kunjungan</th>
                            <th>Nama Pasien</th>
                            <th>Obat</th>
                            <th>Jumlah</th>
                            <th>Dosis</th>
                            <th>Dokter</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resep as $key => $prescription)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>RM-{{ $prescription->kunjungan->pasien->no_rekam_medis }}</td>
                            <td>{{ $prescription->kunjungan->pasien->nama_lengkap }}</td>
                            <td>{{ $prescription->obat->nama_obat }}</td>
                            <td>{{ $prescription->jumlah }} {{ $prescription->obat->satuan }}</td>
                            <td>{{ $prescription->dosis }}</td>
                            <td>{{ $prescription->dokter->nama_lengkap }}</td>
                            <td>
                                <button class="btn btn-sm btn-warning" onclick="showModal('edit', {{ $prescription->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-sm btn-danger" onclick="confirmDelete({{ $prescription->id }})">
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
<div class="modal fade" id="resepModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Tambah Resep</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="resepForm">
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
                                <label class="form-label">Obat</label>
                                <select class="form-select" name="id_obat" id="id_obat" required>
                                    <option value="">Pilih Obat</option>
                                    @foreach($obat as $medicine)
                                        <option value="{{ $medicine->id }}">{{ $medicine->nama_obat }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Jumlah</label>
                                <input type="number" class="form-control" name="jumlah" id="jumlah" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Dosis</label>
                                <input type="text" class="form-control" name="dosis" id="dosis" required>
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
        const modal = new bootstrap.Modal(document.getElementById('resepModal'));
        const form = document.getElementById('resepForm');
        
        if (action === 'create') {
            document.getElementById('modalTitle').textContent = 'Tambah Resep';
            form.reset();
            form.action = "{{ route('resep.store') }}";
            form.method = "POST";
        } else if (action === 'edit' && id) {
            document.getElementById('modalTitle').textContent = 'Edit Resep';
            fetch(`/resep/${id}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('id').value = data.id;
                    document.getElementById('id_kunjungan').value = data.id_kunjungan;
                    document.getElementById('id_obat').value = data.id_obat;
                    document.getElementById('jumlah').value = data.jumlah;
                    document.getElementById('dosis').value = data.dosis;
                    document.getElementById('catatan').value = data.catatan;
                    
                    form.action = `/resep/${data.id}`;
                    form.method = "POST";
                    // Tambahkan method spoofing untuk PUT
                    form.innerHTML += `<input type="hidden" name="_method" value="PUT">`;
                });
        }
        
        modal.show();
    }

    // Handle form submit
    document.getElementById('resepForm').addEventListener('submit', function(e) {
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
            fetch(`/resep/${id}`, {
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