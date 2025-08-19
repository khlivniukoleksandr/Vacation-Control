<?php

use App\Http\Controllers\CityController;
use App\Http\Controllers\ContactInfoController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/',function () {
    return view('home');
})->name('home');
Route::resource('employees', EmployeeController::class);
Route::resource('employees.documents', DocumentController::class);
Route::resource('employees.contact_infos', ContactInfoController::class);
Route::get('/cities/search', [CityController::class, 'search'])->name('cities.search');
Route::post('/cities/store', [CityController::class, 'store'])->name('cities.store');
