<div class="sidebar">
    <div class="sidebar-header">
        <h2>Klinik Sehat</h2>
        <p>{{ auth()->user()->peran->nama_peran }}</p>
    </div>
    <div class="sidebar-menu">
        <ul>
            @if(auth()->user()->peran->nama_peran == 'Admin')
                <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li class="{{ request()->is('pengguna') ? 'active' : '' }}">
                    <a href="{{ route('pengguna.index') }}"><i class="fas fa-users"></i> Pengguna</a>
                </li>
                <li class="{{ request()->is('pegawai') ? 'active' : '' }}">
                    <a href="{{ route('pegawai.index') }}"><i class="bi bi-person-badge"></i> Pegawai</a>
                </li>
                <li class="{{ request()->is('pasien') ? 'active' : '' }}">
                    <a href="{{ route('pasien.index') }}"><i class="bi bi-person-plus"></i> Pasien</a>
                </li>
                <li class="{{ request()->is('layanan') ? 'active' : '' }}">
                    <a href="{{ route('layanan.index') }}"><i class="bi bi-heart-pulse"></i> Layanan</a>
                </li>
                <li class="{{ request()->is('obat') ? 'active' : '' }}">
                    <a href="{{ route('obat.index') }}"><i class="bi bi-capsule"></i> Obat</a>
                </li>
                <li class="{{ request()->is('laporan') ? 'active' : '' }}">
                    <a href="{{ route('laporan.index') }}"><i class="bi bi-file-earmark-text"></i> Laporan</a>
                </li>
            @elseif(auth()->user()->peran->nama_peran == 'Petugas Pendaftaran')
                <li class="{{ request()->is('pendaftaran/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('pendaftaran.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li class="{{ request()->is('wilayah') ? 'active' : '' }}">
                    <a href="{{ route('wilayah.index') }}"><i class="bi bi-map"></i> Wilayah</a>
                </li>
                <li class="{{ request()->is('pasien') ? 'active' : '' }}">
                    <a href="{{ route('pasien.index') }}"><i class="bi bi-person-plus"></i> Pasien</a>
                </li>
                <li class="{{ request()->is('kunjungan') ? 'active' : '' }}">
                    <a href="{{ route('kunjungan.index') }}"><i class="bi bi-calendar-check"></i> Kunjungan</a>
                </li>
                <li class="{{ request()->is('layanan') ? 'active' : '' }}">
                    <a href="{{ route('layanan.index') }}"><i class="bi bi-clipboard-pulse"></i> Layanan Medis</a>
                </li>
                <li class="{{ request()->is('obat') ? 'active' : '' }}">
                    <a href="{{ route('obat.index') }}"><i class="bi bi-capsule"></i> Obat</a>
                </li>
            @elseif(auth()->user()->peran->nama_peran == 'Dokter')
                <li class="{{ request()->is('dokter/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('dokter.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li class="{{ request()->is('kunjungan') ? 'active' : '' }}">
                    <a href="{{ route('kunjungan.index') }}"><i class="bi bi-person-lines-fill"></i> Kunjungan Hari Ini</a>
                </li>
                <li class="{{ request()->is('obat') ? 'active' : '' }}">
                    <a href="{{ route('obat.index') }}"><i class="bi bi-capsule"></i> Obat</a>
                </li>
                <li class="{{ request()->is('tindakan') ? 'active' : '' }}">
                    <a href="{{ route('tindakan.index') }}"><i class="bi bi-file-medical"></i> Rekam Medis</a>
                </li>
                <li class="{{ request()->is('resep') ? 'active' : '' }}">
                    <a href="{{ route('resep.index') }}"><i class="bi bi-prescription2"></i> Resep Obat</a>
                </li>
            @elseif(auth()->user()->peran->nama_peran == 'Kasir')
                <li class="{{ request()->is('kasir/dashboard') ? 'active' : '' }}">
                    <a href="{{ route('kasir.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li class="{{ request()->is('tagihan') ? 'active' : '' }}">
                    <a href="{{ route('tagihan.index') }}"><i class="bi bi-receipt"></i> Tagihan</a>
                </li>
                <li class="{{ request()->is('pembayaran') ? 'active' : '' }}">
                    <a href="{{ route('pembayaran.index') }}"><i class="bi bi-cash-stack"></i> Pembayaran</a>
                </li>
            @endif
        </ul>
    </div>
</div>