<?php

namespace App\Http\Controllers;

use \App\Models\Employee;
use App\Models\VacationUsage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
{

    $today = Carbon::today();
        $thisYear = $today->year;

        $birthdays = Employee::query()
            ->whereNotNull('date_of_birth')
            ->select('first_name', 'last_name', 'date_of_birth')
            ->get();

        $upcomingBirthdays = $birthdays->map(function ($employee) use ($thisYear) {
            $birthDate = Carbon::parse($employee->date_of_birth);
            $nextBirthday = Carbon::create($thisYear, $birthDate->month, $birthDate->day);


            if ($nextBirthday->lt(Carbon::today())) {
                $nextBirthday->addYear();
            }

            return (object)[
                'employee' => $employee,
                'next_birthday' => $nextBirthday,
            ];
        })
        ->sortBy('next_birthday')
        ->take(5);


        $requestedLeaves = VacationUsage::with('employee')
    ->whereIn('status', ['requested', 'declined'])
    ->orderBy(DB::raw('MONTH(start_date)'), 'asc') 
    ->orderBy('start_date', 'asc') 
    ->paginate(5);
    
    return view('home', [
            'upcomingBirthdays' => $upcomingBirthdays,
            'requestedLeaves' => $requestedLeaves
        ]);
    }

}
