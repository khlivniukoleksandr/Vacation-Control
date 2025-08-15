<?php

use App\Http\Controllers\EmployeeController;
use Illuminate\Support\Facades\Route;

Route::get('/',function () {
    return view('home');
})->name('home');
Route::resource('/employees', EmployeeController::class);
