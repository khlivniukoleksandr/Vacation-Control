<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ContactInfoController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\VacationController;
use App\Http\Controllers\WorkScheduleController;
Route::redirect('/', '/login');

Route::middleware(['auth', 'is_admin'])->group(function () {
    Route::get('/admin', [HomeController::class, 'index'])->name('home');
    Route::prefix('admin')->group(function () {
        Route::resource('employees', EmployeeController::class);
        Route::resource('employees.documents', DocumentController::class);
        Route::resource('employees.contact_infos', ContactInfoController::class);
        Route::get('calendar', [WorkScheduleController::class, 'index'])->name('calendar.index');

        Route::post('calendar/save-schedule', [WorkScheduleController::class, 'storeOrUpdate'])
            ->name('calendar.save-schedule');

        Route::post('calendar/publish', [WorkScheduleController::class, 'togglePublication']);

        Route::post('calendar/save-multiple-schedules', [WorkScheduleController::class, 'saveMultipleSchedules']);



        Route::prefix('employees/{employee}')->group(function () {

            Route::post('vacation-accrual', [VacationController::class, 'storeVacationAccrual'])->name('employees.vacation.store');
            Route::get('vacations/usage/create', [VacationController::class, 'createUsage'])->name('vacations.usage.create');
            Route::post('vacations/usage', [VacationController::class, 'storeUsage'])->name('vacations.usage.store');
            Route::post('vacations/{usage}/status', [VacationController::class, 'updateStatus'])
                ->name('vacation.updateStatus');
        });
    });
});
Route::get('/cities/search', [CityController::class, 'search'])->name('cities.search');
Route::post('/cities/store', [CityController::class, 'store'])->name('cities.store');
Route::middleware('auth')->group(function () {
    
    // Сторінка для юзера (role != admin)
    Route::resource('/calendar', controller: WorkScheduleController::class);
    Route::get('/user', [UserProfileController::class, 'show'])->name('user_page.profile');

    Route::get('/my-vacation-schedule', [VacationController::class, 'showUserVacation'])->name('user.user-vacations');

    Route::post('/user/vacations/usage', [VacationController::class, 'storeUsageUser'])->name('user.vacations.store');
    // 

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
