<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HospitalController;
use App\Http\Controllers\PatientController;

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
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', fn () => redirect()->route('hospitals.index'));
    Route::resource('hospitals', HospitalController::class);
    Route::resource('patients', PatientController::class);
    Route::get('patients/filter/{hospital?}', [PatientController::class, 'filter'])
        ->name('patients.filter'); // AJAX filter
    Route::delete('hospitals/{hospital}', [HospitalController::class, 'destroy'])->name('hospitals.destroy');
    Route::delete('patients/{patient}', [PatientController::class, 'destroy'])->name('patients.destroy');
});