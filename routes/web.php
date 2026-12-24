<?php

use App\Http\Controllers\Admin\AgendaController as AdminAgendaController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PortalModuleController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Public\AgendaController;
use App\Http\Controllers\Public\BeritaController;
use App\Http\Controllers\Public\PageController;
use App\Http\Controllers\Public\PengumumanController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/profil', [PageController::class, 'profil'])->name('profil');
Route::get('/program-studi', [PageController::class, 'programStudi'])->name('program-studi');
Route::get('/fasilitas', [PageController::class, 'fasilitas'])->name('fasilitas');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/pengumuman', [PengumumanController::class, 'index'])->name('pengumuman.index');
Route::get('/pengumuman/{slug}', [PengumumanController::class, 'show'])->name('pengumuman.show');

Route::get('/agenda-kajian', [AgendaController::class, 'index'])->name('agenda.index');
Route::get('/agenda-kajian/{slug}', [AgendaController::class, 'show'])->name('agenda.show');

Route::get('/login', fn () => redirect()->route('admin.login'))->name('login');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('admin.login.submit');
});

Route::middleware(['auth', 'can:access-admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/agenda', [AdminAgendaController::class, 'index'])->name('agenda.index');
    Route::get('/agenda/tambah', [AdminAgendaController::class, 'create'])->name('agenda.create');
    Route::post('/agenda', [AdminAgendaController::class, 'store'])->name('agenda.store');
    Route::get('/agenda/{agenda}/ubah', [AdminAgendaController::class, 'edit'])->name('agenda.edit');
    Route::put('/agenda/{agenda}', [AdminAgendaController::class, 'update'])->name('agenda.update');
    Route::delete('/agenda/{agenda}', [AdminAgendaController::class, 'destroy'])->name('agenda.destroy');

    Route::get('/{type}', [AdminPostController::class, 'index'])
        ->where('type', 'berita|pengumuman')
        ->name('posts.index');
    Route::get('/{type}/tambah', [AdminPostController::class, 'create'])
        ->where('type', 'berita|pengumuman')
        ->name('posts.create');
    Route::post('/{type}', [AdminPostController::class, 'store'])
        ->where('type', 'berita|pengumuman')
        ->name('posts.store');
    Route::get('/{type}/{post}/ubah', [AdminPostController::class, 'edit'])
        ->where('type', 'berita|pengumuman')
        ->name('posts.edit');
    Route::put('/{type}/{post}', [AdminPostController::class, 'update'])
        ->where('type', 'berita|pengumuman')
        ->name('posts.update');
    Route::delete('/{type}/{post}', [AdminPostController::class, 'destroy'])
        ->where('type', 'berita|pengumuman')
        ->name('posts.destroy');

    Route::middleware('can:manage-portal')->group(function () {
        Route::get('/pengguna', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/pengguna/tambah', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/pengguna', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/pengguna/{user}/ubah', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/pengguna/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/pengguna/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        Route::get('/konten-portal', PortalModuleController::class)->name('konten-portal');
        Route::get('/prodi-fasilitas', PortalModuleController::class)->name('prodi-fasilitas');

        // HeroSlide CRUD
        Route::get('/hero-slides', [HeroSlideController::class, 'index'])->name('hero-slides.index');
        Route::get('/hero-slides/tambah', [HeroSlideController::class, 'create'])->name('hero-slides.create');
        Route::post('/hero-slides', [HeroSlideController::class, 'store'])->name('hero-slides.store');
        Route::get('/hero-slides/{slide}/ubah', [HeroSlideController::class, 'edit'])->name('hero-slides.edit');
        Route::put('/hero-slides/{slide}', [HeroSlideController::class, 'update'])->name('hero-slides.update');
        Route::delete('/hero-slides/{slide}', [HeroSlideController::class, 'destroy'])->name('hero-slides.destroy');

        // StudyProgram CRUD
        Route::get('/study-programs', [StudyProgramController::class, 'index'])->name('study-programs.index');
        Route::get('/study-programs/tambah', [StudyProgramController::class, 'create'])->name('study-programs.create');
        Route::post('/study-programs', [StudyProgramController::class, 'store'])->name('study-programs.store');
        Route::get('/study-programs/{program}/ubah', [StudyProgramController::class, 'edit'])->name('study-programs.edit');
        Route::put('/study-programs/{program}', [StudyProgramController::class, 'update'])->name('study-programs.update');
        Route::delete('/study-programs/{program}', [StudyProgramController::class, 'destroy'])->name('study-programs.destroy');

        // Facility CRUD
        Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
        Route::get('/facilities/tambah', [FacilityController::class, 'create'])->name('facilities.create');
        Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');
        Route::get('/facilities/{facility}/ubah', [FacilityController::class, 'edit'])->name('facilities.edit');
        Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update');
        Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy');

        // SiteLink CRUD
        Route::get('/site-links', [SiteLinkController::class, 'index'])->name('site-links.index');
        Route::get('/site-links/tambah', [SiteLinkController::class, 'create'])->name('site-links.create');
        Route::post('/site-links', [SiteLinkController::class, 'store'])->name('site-links.store');
        Route::get('/site-links/{link}/ubah', [SiteLinkController::class, 'edit'])->name('site-links.edit');
        Route::put('/site-links/{link}', [SiteLinkController::class, 'update'])->name('site-links.update');
        Route::delete('/site-links/{link}', [SiteLinkController::class, 'destroy'])->name('site-links.destroy');
    });
});
