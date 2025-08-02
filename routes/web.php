<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\{
    PenggunaController,
    PegawaiController,
    PasienController,
    LayananController,
    ObatController,
    LaporanController,
    WilayahController,
    KunjunganController,
    TindakanController,  
    ResepController,
    TagihanController,
    PembayaranController      
};

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::redirect('/', '/login');

Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/pendaftaran/dashboard', [DashboardController::class, 'pendaftaran'])->name('pendaftaran.dashboard');
    Route::get('/dokter/dashboard', [DashboardController::class, 'dokter'])->name('dokter.dashboard');
    Route::get('/kasir/dashboard', [DashboardController::class, 'kasir'])->name('kasir.dashboard');
});

// Routes with 'auth' middleware
Route::middleware('auth')->group(function () {

    // Pengguna Routes
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/pengguna/create', [PenggunaController::class, 'create'])->name('pengguna.create');
    Route::post('/pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
    Route::get('/pengguna/{id}', [PenggunaController::class, 'show'])->name('pengguna.show');
    Route::get('/pengguna/{id}/edit', [PenggunaController::class, 'edit'])->name('pengguna.edit');
    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

    // Pegawai Routes
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
    Route::get('/pegawai/create', [PegawaiController::class, 'create'])->name('pegawai.create');
    Route::post('/pegawai', [PegawaiController::class, 'store'])->name('pegawai.store');
    Route::get('/pegawai/{id}', [PegawaiController::class, 'show'])->name('pegawai.show');
    Route::get('/pegawai/{id}/edit', [PegawaiController::class, 'edit'])->name('pegawai.edit');
    Route::put('/pegawai/{id}', [PegawaiController::class, 'update'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [PegawaiController::class, 'destroy'])->name('pegawai.destroy');

    // Pasien Routes
    Route::get('/pasien', [PasienController::class, 'index'])->name('pasien.index');
    Route::get('/pasien/create', [PasienController::class, 'create'])->name('pasien.create');
    Route::post('/pasien', [PasienController::class, 'store'])->name('pasien.store');
    Route::get('/pasien/{id}', [PasienController::class, 'show'])->name('pasien.show');
    Route::get('/pasien/{id}/edit', [PasienController::class, 'edit'])->name('pasien.edit');
    Route::put('/pasien/{id}', [PasienController::class, 'update'])->name('pasien.update');
    Route::delete('/pasien/{id}', [PasienController::class, 'destroy'])->name('pasien.destroy');

    // Layanan Routes
    Route::get('/layanan', [LayananController::class, 'index'])->name('layanan.index');
    Route::get('/layanan/create', [LayananController::class, 'create'])->name('layanan.create');
    Route::post('/layanan', [LayananController::class, 'store'])->name('layanan.store');
    Route::get('/layanan/{id}', [LayananController::class, 'show'])->name('layanan.show');
    Route::get('/layanan/{id}/edit', [LayananController::class, 'edit'])->name('layanan.edit');
    Route::put('/layanan/{id}', [LayananController::class, 'update'])->name('layanan.update');
    Route::delete('/layanan/{id}', [LayananController::class, 'destroy'])->name('layanan.destroy');

    // Obat Routes
    Route::get('/obat', [ObatController::class, 'index'])->name('obat.index');
    Route::get('/obat/create', [ObatController::class, 'create'])->name('obat.create');
    Route::post('/obat', [ObatController::class, 'store'])->name('obat.store');
    Route::get('/obat/{id}', [ObatController::class, 'show'])->name('obat.show');
    Route::get('/obat/{id}/edit', [ObatController::class, 'edit'])->name('obat.edit');
    Route::put('/obat/{id}', [ObatController::class, 'update'])->name('obat.update');
    Route::delete('/obat/{id}', [ObatController::class, 'destroy'])->name('obat.destroy');

    // Laporan Routes
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');

    // Wilayah
    Route::prefix('wilayah')->group(function() {
        Route::get('/', [WilayahController::class, 'index'])->name('wilayah.index');
        Route::post('/provinsi', [WilayahController::class, 'storeProvinsi'])->name('provinsi.store');
        Route::put('/provinsi/{provinsi}', [WilayahController::class, 'updateProvinsi'])->name('provinsi.update');
        Route::delete('/provinsi/{provinsi}', [WilayahController::class, 'destroyProvinsi'])->name('provinsi.destroy');
        Route::post('/kabupaten', [WilayahController::class, 'storeKabupaten'])->name('kabupaten.store');
        Route::put('/kabupaten/{kabupaten}', [WilayahController::class, 'updateKabupaten'])->name('kabupaten.update');
        Route::delete('/kabupaten/{kabupaten}', [WilayahController::class, 'destroyKabupaten'])->name('kabupaten.destroy');
    });

    // Kunjungan
    Route::resource('kunjungan', KunjunganController::class);
    Route::post('jenis-kunjungan', [KunjunganController::class, 'storeJenis'])->name('jenis-kunjungan.store');
    Route::put('jenis-kunjungan/{jenis}', [KunjunganController::class, 'updateJenis'])->name('jenis-kunjungan.update');
    Route::delete('jenis-kunjungan/{jenis}', [KunjunganController::class, 'destroyJenis'])->name('jenis-kunjungan.destroy');

    // Tindakan Routes 
    Route::get('/tindakan', [TindakanController::class, 'index'])->name('tindakan.index');
    Route::get('/tindakan/create', [TindakanController::class, 'create'])->name('tindakan.create');
    Route::post('/tindakan', [TindakanController::class, 'store'])->name('tindakan.store');
    Route::get('/tindakan/{id}', [TindakanController::class, 'show'])->name('tindakan.show');
    Route::get('/tindakan/{id}/edit', [TindakanController::class, 'edit'])->name('tindakan.edit');
    Route::put('/tindakan/{id}', [TindakanController::class, 'update'])->name('tindakan.update');
    Route::delete('/tindakan/{id}', [TindakanController::class, 'destroy'])->name('tindakan.destroy');

    // Resep Routes 
    Route::get('/resep', [ResepController::class, 'index'])->name('resep.index');
    Route::get('/resep/create', [ResepController::class, 'create'])->name('resep.create');
    Route::post('/resep', [ResepController::class, 'store'])->name('resep.store');
    Route::get('/resep/{id}', [ResepController::class, 'show'])->name('resep.show');
    Route::get('/resep/{id}/edit', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('/resep/{id}', [ResepController::class, 'update'])->name('resep.update');
    Route::delete('/resep/{id}', [ResepController::class, 'destroy'])->name('resep.destroy');

    // Tagihan Routes
    Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::get('/tagihan/{id}', [TagihanController::class, 'show'])->name('tagihan.show');
    Route::post('/tagihan/{id}/bayar', [TagihanController::class, 'prosesPembayaran'])->name('tagihan.bayar');

    // Pembayaran Routes
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{id}', [PembayaranController::class, 'show'])->name('pembayaran.show');
    Route::delete('/pembayaran/{id}', [PembayaranController::class, 'destroy'])->name('pembayaran.destroy');
});