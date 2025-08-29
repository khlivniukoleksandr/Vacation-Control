<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Employee;
use App\Models\VacationUsage;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function index()
{
    $today = Carbon::today();
    $onVacation = VacationUsage::where('status', 'confirmed')
        ->where('start_date', '<=', $today)
        ->where('end_date', '>=', $today)
        ->distinct('employee_id')
        ->count('employee_id');

    $totalEmployees = Employee::count();

    $activeContracts = Employee::where('is_permanent', true)
    ->orWhereNull('contract_end_date')
    ->orWhere('contract_end_date', '>', now())
    ->count();

    $permanentContract = Employee::where('is_permanent', true)->count();

    return view('home', compact('totalEmployees','onVacation', 'activeContracts', 'permanentContract'));
}

}
