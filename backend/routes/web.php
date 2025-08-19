<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ContactInfoController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;


Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home');})->name('home');
    Route::resource('employees', EmployeeController::class);
    Route::resource('employees.documents', DocumentController::class);
    Route::resource('employees.contact_infos', ContactInfoController::class);
    Route::get('/cities/search', [CityController::class, 'search'])->name('cities.search');
    Route::post('/cities/store', [CityController::class, 'store'])->name('cities.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
