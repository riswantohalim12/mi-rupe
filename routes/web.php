<?php

use App\Http\Controllers\AgendaController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\MapelController;
use App\Http\Controllers\NilaiMapelController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KepalaSekolahController;
use App\Http\Controllers\OrangTuaController;
use App\Models\Agenda;
use App\Models\Galeri;
use App\Models\Pengumuman;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $pengumuman = Pengumuman::orderBy('id', 'DESC')->take(3)->get();
    $agenda = Agenda::orderBy('id', 'DESC')->take(3)->get();
    $galeri = Galeri::orderBy('id', 'DESC')->take(3)->get();

    return view('landing.home', ['pengumuman'=>$pengumuman, 'agenda'=>$agenda, 'galeri'=>$galeri]);
})->name('landing.home');

Route::get('/about', function () {
    return view('landing.about');
})->name('landing.about');

Route::get('agenda/all',[AgendaController::class, 'all'])->name('agenda.all');
Route::get('guru/all',[GuruController::class, 'all'])->name('guru.all');
Route::get('galeri/all',[GaleriController::class, 'all'])->name('galeri.all');
Route::get('pengumuman/all',[PengumumanController::class, 'all'])->name('pengumuman.all');

// WAJIB LOGIN
Route::middleware(['auth', 'verified'])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ==============================================================
    // 1. ROUTE PUBLIC (Bisa dilihat oleh Admin, Guru, Siswa, Kepsek)
    // ==============================================================
    Route::get('agenda', [AgendaController::class, 'index'])->name('agenda.index');
    Route::get('galeri', [GaleriController::class, 'index'])->name('galeri.index');
    Route::get('pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');

    // ==============================================================
    // 2. ROUTE ADMIN SAJA (Master Data)
    // ==============================================================
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('galeri', GaleriController::class)->except(['index', 'show']);
        Route::resource('pengumuman', PengumumanController::class)->except(['index', 'show']);
        
        Route::resource('guru', GuruController::class)->except(['index', 'show']);
        Route::resource('siswa', SiswaController::class)->except(['index', 'show']);
        Route::resource('mapel', MapelController::class)->except(['index', 'show']);
        Route::resource('kelas', KelasController::class)->except(['index', 'show']);
        Route::resource('kepala-sekolah', KepalaSekolahController::class);

        Route::middleware(['role:admin'])->group(function () {
        // ... (rute admin lainnya biarkan saja) ...
        Route::resource('kepala-sekolah', KepalaSekolahController::class);
        
        // --- Tambahkan Baris Ini ---
        Route::resource('orang-tua', OrangTuaController::class);
        });

        
    });

    // ==============================================================
    // 3. ROUTE ADMIN & GURU (Bisa Tambah Agenda & Kelola Nilai)
    // ==============================================================
    Route::middleware(['role:admin,guru'])->group(function () {
        // Karena diletakkan di sini, Guru & Admin sekarang BISA mengakses /agenda/create
        Route::resource('agenda', AgendaController::class)->except(['index', 'show']);
        Route::resource('nilai-mapel', NilaiMapelController::class)->except(['index', 'show']);
    });


    // ==============================================================
    // 4. ROUTE READ-ONLY (Pantauan untuk Kepala Madrasah dkk)
    // ==============================================================
    Route::middleware(['role:admin,guru,kepala_madrasah'])->group(function () {
        Route::get('guru', [GuruController::class, 'index'])->name('guru.index');
        Route::get('siswa', [SiswaController::class, 'index'])->name('siswa.index');
        Route::get('/siswa/kelas/{id}', [SiswaController::class, 'siswaKelas'])->name('siswa.kelas');
        Route::get('kelas', [KelasController::class, 'index'])->name('kelas.index');
        Route::get('mapel', [MapelController::class, 'index'])->name('mapel.index');
    });

    // ==============================================================
    // 5. ROUTE LIHAT NILAI (Admin, Guru, Kepsek, Siswa, dan ORANG TUA)
    // ==============================================================
    Route::middleware(['role:admin,guru,kepala_madrasah,siswa,orangtua'])->group(function () {
        Route::get('nilai-mapel', [NilaiMapelController::class, 'index'])->name('nilai-mapel.index');
    });

    // ==============================================================
    // 6. ROUTE SHOW DETAIL (HARUS DI PALING BAWAH)
    // ==============================================================
    Route::get('agenda/{agenda}', [AgendaController::class, 'show'])->name('agenda.show');
    Route::get('galeri/{galeri}', [GaleriController::class, 'show'])->name('galeri.show');
    Route::get('pengumuman/{pengumuman}', [PengumumanController::class, 'show'])->name('pengumuman.show');

});

require __DIR__.'/auth.php';