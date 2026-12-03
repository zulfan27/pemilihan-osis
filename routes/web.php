<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VoterController;

Route::get('/', [AuthController::class, 'welcome'])->name('welcome');
Route::get('/login', [AuthController::class, 'show'])->name('login');
Route::get('/admin/login', [AuthController::class, 'showAdmin'])->name('admin.login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::resource('kandidat', AdminController::class)->parameters(['kandidat' => 'candidate']);
    Route::get('/pemilih', [AdminController::class, 'voters'])->name('voters');
    Route::post('/pemilih', [AdminController::class, 'storeVoter'])->name('voters.store');
    Route::get('/pemilih/{voter}/edit', [AdminController::class, 'editVoter'])->name('voters.edit');
    Route::put('/pemilih/{voter}', [AdminController::class, 'updateVoter'])->name('voters.update');
    Route::post('/pemilih/{voter}/token', [AdminController::class, 'regenerateToken'])->name('voters.token');
    Route::post('/pengaturan', [AdminController::class, 'toggleElection'])->name('settings');
    Route::get('/hasil', [AdminController::class, 'results'])->name('results');
});

Route::middleware('voter')->group(function () {
    Route::get('/bilik-suara', [VoterController::class, 'index'])->name('voter.ballot');
    Route::post('/bilik-suara/{candidate}', [VoterController::class, 'vote'])->name('voter.vote');
});
