<?php
use App\Http\Controllers\PatientController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;


Route::resource('patients', PatientController::class);
Route::resource('treatments', TreatmentController::class);
Route::resource('registrations', RegistrationController::class);

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');
