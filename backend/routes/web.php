<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ContactInfoController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VacationController;

Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::resource('employees', EmployeeController::class);
    Route::resource('employees.documents', DocumentController::class);
    Route::resource('employees.contact_infos', ContactInfoController::class);
    Route::get('/cities/search', [CityController::class, 'search'])->name('cities.search');
    Route::post('/cities/store', [CityController::class, 'store'])->name('cities.store');

    Route::prefix('employees/{employee}')->group(function () {
        Route::get('vacations/accrual/create', [VacationController::class, 'createAccrual'])->name('vacations.accrual.create');
        Route::post('vacations/accrual', [VacationController::class, 'storeAccrual'])->name('vacations.accrual.store');

        Route::get('vacations/usage/create', [VacationController::class, 'createUsage'])->name('vacations.usage.create');
        Route::post('vacations/usage', [VacationController::class, 'storeUsage'])->name('vacations.usage.store');
});


});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
