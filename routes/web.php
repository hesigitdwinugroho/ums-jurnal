<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\FakultasController;
use App\Http\Controllers\ProdiController;
use App\Http\Controllers\DosenController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
Route::get('/', function () {
    return view('auth.login');
});

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard routes per role
Route::middleware(['auth'])->group(function () {
	Route::get('/admin/dashboard', function () {
		return view('dashboard.admin');
	})->name('admin.dashboard');
	Route::get('/kaprodi/dashboard', function () {
		return view('dashboard.kaprodi');
	})->name('kaprodi.dashboard');
	Route::get('/dekan/dashboard', function () {
		return view('dashboard.dekan');
	})->name('dekan.dashboard');
	// Master Data (hanya admin)
	Route::middleware(['role:admin'])->group(function () {
		Route::resource('fakultas', App\Http\Controllers\FakultasController::class);
		Route::resource('prodi', App\Http\Controllers\ProdiController::class);
		Route::resource('dosen', App\Http\Controllers\DosenController::class);
	Route::resource('publikasi', App\Http\Controllers\PublikasiController::class);
	// Endpoint fetch API Python
	Route::get('publikasi/fetch/python/{dosen_id}/{sumber}', [App\Http\Controllers\PublikasiController::class, 'fetchFromPython'])->name('publikasi.fetch.python');
	// Endpoint fetch API eksternal
	Route::get('publikasi/fetch/external/{dosen_id}/{sumber}', [App\Http\Controllers\PublikasiController::class, 'fetchFromExternal'])->name('publikasi.fetch.external');
	});
});
