<?php

use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InfoUserController;
use App\Http\Controllers\KtkController;
use App\Http\Controllers\KtpController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Perkebunan;
use App\Http\Controllers\PerkebunanController;
use App\Http\Controllers\PksController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ResetController;
use App\Http\Controllers\SessionsController;
use App\Http\Controllers\TagihanController;
use App\Http\Controllers\TruckController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::middleware(['cekjabatan:admin'])->group(function () {
    Route::get('indexs', [LoginController::class, 'tampilansetelahlogin'])->name('admin.login');
    Route::get('perkebunans', [PerkebunanController::class, 'tampilhalaman'])->name('admin.perkebunan');
    Route::get('pkss', [PksController::class, 'tampilhalamanpks'])->name('admin.pks');
    Route::get('dumptrucks', [TruckController::class, 'tampilhalamantruck'])->name('admin.truck');
    Route::get('ktks', [KtkController::class, 'tampilhalamanktk'])->name('admin.ktk');
    Route::get('ktps', [KtpController::class, 'tampilhalamanktp'])->name('admin.ktp');
    Route::get('tagihans', [TagihanController::class, 'tampilhalamantagihan'])->name('admin.tagihan');
    Route::post('simpanktks', [KtkController::class, 'simpan'])->name('admin.simpanktk');
});

Route::middleware(['cekjabatan:supir'])->group(function () {
    Route::get('indeks', [LoginController::class, 'tampilansetelahlogin'])->name('supir.login');
    Route::get('perkebunans', [PerkebunanController::class, 'tampilhalaman'])->name('admin.perkebunan');
    Route::get('pkss', [PksController::class, 'tampilhalamanpks'])->name('admin.pks');
    Route::get('dumptrucks', [TruckController::class, 'tampilhalamantruck'])->name('admin.truck');
    Route::get('ktks', [KtkController::class, 'tampilhalamanktk'])->name('admin.ktk');
    Route::get('ktps', [KtpController::class, 'tampilhalamanktp'])->name('admin.ktp');
    Route::get('tagihans', [TagihanController::class, 'tampilhalamantagihan'])->name('admin.tagihan');
    Route::post('simpanktks', [KtkController::class, 'simpan'])->name('admin.simpanktk');
});

Route::middleware(['cekjabatan:owner'])->group(function () {
    Route::get('index', [LoginController::class, 'tampilansetelahlogin'])->name('index.login');

    Route::get('driver', [DriverController::class, 'tampilhalamandriver'])->name('owner.driver');
    Route::post('simpandriver', [DriverController::class, 'simpan'])->name('owner.simpandriver');
    Route::put('/editdriver/{id}', [DriverController::class, 'edit'])->name('owner.updatedriver');
    Route::delete('/hapusdriver/{id}', [DriverController::class, 'hapus'])->name('owner.hapusdriver');

    Route::get('perkebunan', [PerkebunanController::class, 'tampilhalaman'])->name('owner.perkebunan');
    Route::post('simpankebun', [PerkebunanController::class, 'simpan'])->name('owner.simpankebun');
    Route::put('/editkebun/{id}', [PerkebunanController::class, 'edit'])->name('owner.updatekebun');
    Route::delete('/hapuskebun/{id}', [PerkebunanController::class, 'hapus'])->name('owner.hapuskebun');

    Route::get('pks', [PksController::class, 'tampilhalamanpks'])->name('owner.pks');
    Route::post('simpanpabrik', [PksController::class, 'simpan'])->name('owner.simpanpks');
    Route::put('/editpabrik/{id}', [PksController::class, 'edit'])->name('owner.updatepabrik');
    Route::delete('/hapuspabrik/{id}', [PksController::class, 'hapus'])->name('owner.hapuspabrik');


    Route::get('dumptruck', [TruckController::class, 'tampilhalamantruck'])->name('owner.truck');
    Route::post('simpantruck', [TruckController::class, 'simpan'])->name('owner.simpantruck');
    Route::put('/edittruck/{id}', [TruckController::class, 'edit'])->name('owner.updatetruck');
    Route::delete('/hapustruck/{id}', [TruckController::class, 'hapus'])->name('owner.hapustruck');

    Route::get('ktk', [KtkController::class, 'tampilhalamanktk'])->name('owner.ktk');
    Route::get('ktp', [KtpController::class, 'tampilhalamanktp'])->name('owner.ktp');
    Route::get('tagihan', [TagihanController::class, 'tampilhalamantagihan'])->name('owner.tagihan');
});






Route::group(['middleware' => 'guest'], function () {
    Route::get('/loginadmin', [LoginController::class, 'viewhalamanadmin']);
    Route::get('/loginowner', [LoginController::class, 'viewhalamanowner']);
    Route::get('/logindriver', [LoginController::class, 'viewhalamandriver']);
    Route::post('prosesloginadmin', [LoginController::class, 'loginAdmin'])->name('proses.loginadmin');
    Route::post('prosesloginowner', [LoginController::class, 'loginOwner'])->name('proses.loginowner');
    Route::post('proseslogindriver', [LoginController::class, 'loginDriver'])->name('proses.logindriver');
});

Route::post('/logout', [LoginController::class, 'logouts'])->name('logouts');

Route::get('/loginadmin', function () {
    return view('login/loginadmin');
})->name('login');
