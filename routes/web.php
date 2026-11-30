<?php
use App\Http\Controllers\TreeController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\JurnalController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\DonationController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DonasiController;
use App\Http\Controllers\BerandaController;
use Illuminate\Http\Request;
use App\Livewire\KalenderJadwal;
use App\Http\Controllers\DokumentasiController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Donasi;
use App\Models\DetailDonasi;



Route::get('/', [BerandaController::class, 'index'])->name('beranda');

Route::middleware('guest:donatur,komunitas')->group(function () {
    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/registrasi', [AuthController::class, 'registerView'])->name('register');
    Route::post('/registrasi', [AuthController::class, 'register']);
});
Route::get('/beranda', [BerandaController::class, 'index'])->name('beranda');
Route::get('/dokumentasi', [DokumentasiController::class, 'index'])->name('dokumentasi.index');
Route::get('/dokumentasi/{id_jadwal}', [DokumentasiController::class, 'show'])->name('dokumentasi.show');

Route::middleware('auth:donatur,komunitas')->group(function () {
    
    Route::get('/profil', [AuthController::class, 'profile'])->name('profil');
    Route::get('/profil/edit', [AuthController::class, 'editProfile'])->name('profil.edit');
    Route::post('/profil/edit', [AuthController::class, 'updateProfile'])->name('profil.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    Route::get('/donasi/{donasi}/detail', [DonasiController::class, 'detailUser'])->name('donasi.detail-user');

    // Rute Kirim Bukti Donasi
    Route::get('/kirim-bukti-donasi', function () {
        return view('components.kirim-bukti-donasi'); 
    })->name('kirim-bukti');

    // Proses Upload Bukti Donasi

//Route::get('/donasi', [JadwalController::class, 'index'])
  //  ->name('donasi');

  
    // Halaman Lihat Informasi Donasi
    Route::get('/donasi', [DonasiController::class, 'index'])
        ->name('donasi');

    Route::get('/help', function () {
        return view('help');
    })->name('help');

    // Halaman Donasi Bulanan (hasil pull branch cia)
    Route::get('/donasi-bulanan/{idJadwal}', [DonasiController::class, 'tanaman'])
        ->name('donasi.bulanan');

    // Halaman Pembayaran Donasi
    Route::get('/donasi-pembayaran', [DonasiController::class, 'tampilPembayaran'])
        ->name('donasi.pembayaran.tampil');

    Route::post('/donasi-pembayaran', [DonasiController::class, 'pembayaran'])
        ->name('donasi.pembayaran');

    // Kirim Bukti Donasi
    Route::post('/kirim-bukti-donasi', [DonasiController::class, 'store'])
        ->name('kirim-bukti.store');

    // Daftar Pendonasi
    Route::get('/daftar-pendonasi', [DonasiController::class, 'verifikasiIndex'])
        ->name('donasi.verifikasi');

    Route::patch('/daftar-pendonasi/{donasi}', [DonasiController::class, 'verifikasiUpdate'])
        ->name('donasi.verifikasi.update');

    // Donasi Sukarela
    Route::get('/donasi-sukarela', [DonasiController::class, 'sukarela'])
        ->name('donasi.sukarela');

    // Detail Donasi
    Route::get('/donasi-detail/{idJadwal}', [DonasiController::class, 'detail'])
        ->name('donasi.detail');

});


// Rute untuk Halaman Bantuan Pembayaran

Route::get('/jurnal', function () {
    return view('Jurnal.Jurnal');
})->name('jurnal');

Route::middleware('auth:komunitas')->group(function () {
    Route::get('/kelola-jurnal', [JurnalController::class, 'index'])->name('jurnals.index');
    Route::get('/input-jurnal', [JurnalController::class, 'create'])->name('jurnals.create');
    Route::post('/input-jurnal', [JurnalController::class, 'store'])->name('jurnals.store');
    Route::get('/edit-jurnal/{jurnal}', [JurnalController::class, 'edit'])->name('jurnals.edit');
    Route::put('/edit-jurnal/{jurnal}', [JurnalController::class, 'update'])->name('jurnals.update');
    Route::delete('/kelola-jurnal/{jurnal}', [JurnalController::class, 'destroy'])->name('jurnals.destroy');
    Route::get('/komunitas/donasi/{donasi}/sertifikat', [DonasiController::class, 'sertifikatForm'])
        ->name('komunitas.donasi.sertifikat');
    Route::post('/komunitas/donasi/{donasi}/sertifikat', [DonasiController::class, 'sertifikatUpload'])
        ->name('komunitas.donasi.sertifikat.upload');
    Route::delete('/komunitas/donasi/{donasi}/sertifikat', [DonasiController::class, 'sertifikatHapus'])
        ->name('komunitas.donasi.sertifikat.hapus');
    });
Route::middleware('auth:komunitas')
    ->prefix('komunitas/dokumentasi')
    ->name('komunitas.dokumentasi.')
    ->group(function () {
        Route::get('/', [DokumentasiController::class, 'kelola'])->name('index');
        Route::get('/create/{jadwal}', [DokumentasiController::class, 'create'])->name('create');
        Route::post('/{jadwal}', [DokumentasiController::class, 'store'])->name('store');
        Route::get('/{dokumentasi}/edit', [DokumentasiController::class, 'edit'])->name('edit');
        Route::put('/{dokumentasi}', [DokumentasiController::class, 'update'])->name('update');
        Route::delete('/{dokumentasi}', [DokumentasiController::class, 'destroy'])->name('destroy');
});

Route::middleware('auth:komunitas')
    ->prefix('komunitas/donasi')
    ->name('komunitas.donasi.')
    ->group(function () {
        Route::get('/riwayat', [DonasiController::class, 'verifikasiIndex'])->name('riwayat');
        Route::get('/{donasi}/detail', [DonasiController::class, 'verifikasiShow'])->name('detail');
        Route::patch('/{donasi}/verifikasi', [DonasiController::class, 'verifikasiUpdate'])->name('verifikasi');
    });

Route::view('/tentang-kami', 'tentang-kami')->name('tentang');

Route::middleware('auth:donatur')->group(function () {
    Route::get('/donasi/{donasi}/sertifikat/unduh', [DonasiController::class, 'sertifikatUnduh'])
        ->name('donasi.sertifikat.unduh');
    Route::get('/donasi/{donasi}/sertifikat/preview', [DonasiController::class, 'sertifikatPreview'])
    ->name('donasi.sertifikat.preview');
});