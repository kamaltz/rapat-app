<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\GoogleController;
use App\Http\Controllers\DocumentationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\AbsenController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\PresenceDetailController;
use App\Http\Controllers\PresenceController;

Route::get('/', function () {
    return view('admin/login');
})->name('home');

//Route admin
Route::prefix('admin')->group(function () {
    // Login
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');

    // Register
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('admin.register');
    Route::post('/register', [AuthController::class, 'register'])->name('admin.register.submit');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Protected Dashboard
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('admin.dashboard');
    });
});

// Dokumentasi global
Route::prefix('admin')->middleware('auth:admin')->group(function () {
    Route::get('documentation', [DocumentationController::class, 'index'])->name('documentation.index');
    Route::get('documentation/create', [DocumentationController::class, 'create'])->name('documentation.create');
    Route::post('documentation/store', [DocumentationController::class, 'store'])->name('documentation.store');
    // Edit dan Update
    Route::get('/{documentation}/edit', [DocumentationController::class, 'edit'])->name('documentation.edit');
    Route::put('/{documentation}', [DocumentationController::class, 'update'])->name('documentation.update');
    //Hapus
    Route::delete('documentation/{documentation}', [DocumentationController::class, 'destroy'])->name('documentation.destroy');
});

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
});

//dashboard Admin
Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});


//role admin
Route::resource('presence',PresenceController::class);
Route::delete('presence-detail/{id}', [PresenceDetailController::class, 'destroy'])->name('presence-detail.destroy');
Route::get('presence-detail/export-pdf/{id}', [PresenceDetailController::class, 'exportPdf'])->name('presence-detail.export-pdf');


//Route User

//publik
Route::get('absen/{slug}', [AbsenController::class, 'index'])->name('absen.index');
Route::post('absen/save/{id}', [AbsenController::class, 'save'])->name('absen.save');

// Login manual
Route::get('/login', [UserAuthController::class, 'showLogin'])->name('login');
Route::post('/login', [UserAuthController::class, 'login'])->name('user.login.submit');

// Register
Route::get('/register', [RegisterController::class, 'showRegister'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.submit');

// Logout
Route::post('/logout', [UserAuthController::class, 'logout'])->name('user.logout');

// Login Google
Route::get('/login/google', [GoogleController::class, 'redirectToGoogle'])->name('login.google');
Route::get('/login/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Dashboard
// Route::middleware('auth:user')->group(function () {
    Route::get('/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
// });

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('google.login');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);