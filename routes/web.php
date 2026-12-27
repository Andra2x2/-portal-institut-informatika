
<?php

use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ProjectController as AdminProjectController;
use App\Http\Controllers\Admin\TagController as AdminTagController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// ==========================================
// HALAMAN PUBLIK PORTAL INSTITUT INFORMATIKA
// ==========================================

Route::get('/', [PortalController::class, 'home'])
    ->name('home');

Route::get('/berita', [PortalController::class, 'news'])
    ->name('news');

Route::get('/pengumuman', [PortalController::class, 'announcements'])
    ->name('announcements');

Route::get('/profil', [PortalController::class, 'profile'])
    ->name('profile');

Route::get('/program-studi', [PortalController::class, 'studyPrograms'])
    ->name('study-programs');

Route::get('/fasilitas', [PortalController::class, 'facilities'])
    ->name('facilities');

// ==========================================
// PORTOFOLIO PROYEK MAHASISWA
// ==========================================

Route::get('/portofolio', [ProjectController::class, 'index'])
    ->name('projects.index');

Route::get('/portofolio/{slug}', [ProjectController::class, 'show'])
    ->name('projects.show');

// ==========================================
// PANEL ADMIN (TERLINDUNGI AUTENTIKASI)
// ==========================================

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.store');
    });

    Route::middleware('auth')->group(function () {
        Route::delete('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/projects', [AdminProjectController::class, 'index'])->name('projects.index');
        Route::get('/projects/create', [AdminProjectController::class, 'create'])->name('projects.create');
        Route::post('/projects', [AdminProjectController::class, 'store'])->name('projects.store');
        Route::get('/projects/{project}/edit', [AdminProjectController::class, 'edit'])->name('projects.edit');
        Route::put('/projects/{project}', [AdminProjectController::class, 'update'])->name('projects.update');
        Route::delete('/projects/{project}', [AdminProjectController::class, 'destroy'])->name('projects.destroy');

        Route::get('/tags', [AdminTagController::class, 'index'])->name('tags.index');
        Route::get('/tags/create', [AdminTagController::class, 'create'])->name('tags.create');
        Route::post('/tags', [AdminTagController::class, 'store'])->name('tags.store');
        Route::get('/tags/{tag}/edit', [AdminTagController::class, 'edit'])->name('tags.edit');
        Route::put('/tags/{tag}', [AdminTagController::class, 'update'])->name('tags.update');
        Route::delete('/tags/{tag}', [AdminTagController::class, 'destroy'])->name('tags.destroy');
    });
});

// ==========================================
// DASHBOARD DAN PROFILE LARAVEL
// ==========================================

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
