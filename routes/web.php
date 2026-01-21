<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\VariabelController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PerangkinganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;


Route::get('/users', [UserController::class, 'index'])->name('users.index');

/* LOGIN */
Route::get('/', function () {
    return view('welcome');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::resource('alternatif', AlternatifController::class);
    Route::resource('kriteria', KriteriaController::class);
    Route::resource('user', UserController::class);

    Route::get('/hasil', [HasilController::class, 'index']);
});

Route::middleware(['auth', 'role:pakar1'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/alternatif', [AlternatifController::class, 'index']);
    Route::get('/penilaian', [PenilaianController::class, 'index']);
    Route::post('/penilaian/store', [PenilaianController::class, 'store']);
});


/* REGISTER */
Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.post');

/* LOGOUT */
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

/* DASHBOARD */
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile');

    Route::get('/profile/edit', function () {
        return view('profile.edit');
    })->name('profile.edit');

    Route::post('/profile/update-name', [ProfileController::class, 'updateName'])
        ->name('profile.updateName');
});


Route::middleware('auth')->group(function () {

    Route::get('/settings', function () {
        return view('settings.index');
    })->name('settings');

    Route::post('/password/update', [ProfileController::class, 'updatePassword'])
    ->name('password.update');
});


Route::middleware('auth')->group(function () {
    Route::get('/alternatives', [AlternativeController::class, 'index'])->name('alternatives.index');
    Route::get('/alternatives/create', [AlternativeController::class, 'create'])->name('alternatives.create');
    Route::post('/alternatives', [AlternativeController::class, 'store'])->name('alternatives.store');
    Route::get('/alternatives/{id}/edit', [AlternativeController::class, 'edit'])->name('alternatives.edit');
    Route::put('/alternatives/{id}', [AlternativeController::class, 'update'])->name('alternatives.update');
    Route::delete('/alternatives/{id}', [AlternativeController::class, 'destroy'])->name('alternatives.destroy');
    Route::get('/alternatives/{alternative}', [AlternativeController::class, 'show'])->name('alternatives.show');
});

Route::resource('variabel', VariabelController::class)
    ->middleware('auth');

Route::get('/penilaian', [PenilaianController::class, 'index'])
    ->name('penilaian.index');
Route::post('/penilaian', [PenilaianController::class, 'store'])
    ->name('penilaian.store');
Route::get('/penilaian/input/{id}', [PenilaianController::class, 'create'])
    ->name('penilaian.create');
Route::get('/penilaian/edit/{alternative_id}', [PenilaianController::class, 'edit'])
    ->name('penilaian.edit');
Route::put('/penilaian/update/{alternative_id}', [PenilaianController::class, 'update'])
    ->name('penilaian.update');
Route::resource('penilaian', PenilaianController::class)
     ->except(['show']);

Route::get('/perangkingan', [PerangkinganController::class, 'index'])
    ->name('perangkingan.index');
Route::get('/perangkingan/detail/{id}', [PerangkinganController::class, 'detail'])
    ->name('perangkingan.detail');
Route::post('/perangkingan/reset', [PerangkinganController::class, 'reset'])
    ->name('perangkingan.reset');
Route::get('/perangkingan/download', [PerangkinganController::class, 'downloadCsv'])
    ->name('perangkingan.download')
    ->middleware('auth');


Route::resource('alternatives', AlternativeController::class);
Route::resource('variabel', VariabelController::class);
Route::resource('penilaian', PenilaianController::class);
Route::resource('perangkingan', PerangkinganController::class);