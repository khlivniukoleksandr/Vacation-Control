<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\VacationUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $startDate = Carbon::today()->subDays(2);
        $endDate = Carbon::today()->addDays(30);

        $birthdays = Employee::query()
            ->whereNotNull('date_of_birth')
            ->select('id', 'first_name', 'last_name', 'date_of_birth')
            ->get();

        $upcomingBirthdays = $birthdays->flatMap(function ($employee) {
            $birthDate = Carbon::parse($employee->date_of_birth);
            $thisYear = Carbon::today()->year;
            $nextYear = Carbon::today()->year + 1;

            return [
                (object)[
                    'employee' => $employee,
                    'next_birthday' => Carbon::create($thisYear, $birthDate->month, $birthDate->day)
                ],
                (object)[
                    'employee' => $employee,
                    'next_birthday' => Carbon::create($nextYear, $birthDate->month, $birthDate->day)
                ]
            ];
        })
        ->filter(function ($birthday) use ($startDate, $endDate) {
            return $birthday->next_birthday->between($startDate, $endDate);
        })
        ->unique('next_birthday')
        ->sortBy('next_birthday');

        $perPageBirthdays = 5;
        $currentPageBirthdays = $request->input('birthdays', 1);
        $currentItemsBirthdays = $upcomingBirthdays->slice(($currentPageBirthdays - 1) * $perPageBirthdays, $perPageBirthdays)->all();

        $upcomingBirthdays = new LengthAwarePaginator(
            $currentItemsBirthdays,
            $upcomingBirthdays->count(),
            $perPageBirthdays,
            $currentPageBirthdays,
            [
                'path' => $request->url(),
                'pageName' => 'birthdays',
            ]
        );
        
        // Відпустки
        $perPageLeaves = 5;
        $currentPageLeaves = $request->input('requests', 1);
        
        $requestedLeaves = VacationUsage::with('employee')
            ->whereIn('status', ['requested'])
            ->orderBy(DB::raw('MONTH(start_date)'), 'asc')
            ->orderBy('start_date', 'asc')
            ->paginate($perPageLeaves, ['*'], 'requests', $currentPageLeaves);

        // Закінчення контракту
        $today = Carbon::today();
        $thirtyDaysFromNow = Carbon::today()->addDays(30);

        $expiringContracts = Employee::whereBetween('contract_end_date', [$today, $thirtyDaysFromNow])
        ->orderBy('contract_end_date', 'asc')
        ->get();
        return view('home', [
            'upcomingBirthdays' => $upcomingBirthdays,
            'requestedLeaves' => $requestedLeaves,
            'expiringContracts' => $expiringContracts,

        ]);
    }
}