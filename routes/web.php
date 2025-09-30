<?php

use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LokasiController;

Route::get('/', function () {
    return view('dashboard', ['title' => 'Dashboard']);
});

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Actions for statuses: finalize, reopen, send to Menpan
Route::post('/dashboard/finalize/{index}', [DashboardController::class, 'finalize'])->name('dashboard.finalize');
Route::post('/dashboard/reopen/{index}', [DashboardController::class, 'reopen'])->name('dashboard.reopen');
Route::post('/dashboard/send/{index}', [DashboardController::class, 'sendToMenpan'])->name('dashboard.send');

// Usulan Formasi PPPK pages
// Note: daftar usulan removed — dashboard will display faskes list from lokal DB
Route::get('/usulan/create/{id}', [DashboardController::class, 'usulanCreate'])->name('usulan.create');
Route::post('/usulan/store', [DashboardController::class, 'usulanStore'])->name('usulan.store');


Route::get('lokasi', [LokasiController::class,'index'])->name('lokasi.index')  ;
Route::get('add', [LokasiController::class,'store'])->name('lokasi.store')  ;

use App\Http\Controllers\AuthController;

