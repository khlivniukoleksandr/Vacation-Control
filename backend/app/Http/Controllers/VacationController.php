<?php

namespace App\Http\Controllers;

use App\Http\Requests\AccrualVacationRequest;
use App\Http\Requests\VacationUsageRequest;
use App\Models\AccrualVacation;
use App\Models\Employee;
use App\Models\VacationUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class VacationController extends Controller
{
    public function createAccrual(Employee $employee)
    {
        return view('employees.vacations-accrual', compact('employee'));
    }

    public function createUsage(Employee $employee)
    {
        return view('employees.vacations-usage', compact('employee'));
    }


    public function storeAccrual(AccrualVacationRequest $request, Employee $employee){
        AccrualVacation::create([
            'employee_id' => $employee->id,
            'vacation_hours' => $request->vacation_hours,
            'added_at' => $request->added_at ?? now(),
            'comment' => $request->comment,
        ]);

        return redirect()
        ->route('employees.show', $employee);

    }

    public function storeUsage(VacationUsageRequest $request, Employee $employee){
        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $daysUsed = $start->diffInDays($end) + 1;
        $hoursUsed = $daysUsed * 24;

        VacationUsage::create([
            'employee_id' => $employee->id,
            'start_date' => $start,
            'end_date' => $end,
            'confirmed' => $request->boolean('confirmed'),
            'hours_used' => $hoursUsed,
            'comment' => $request->comment,
        ]);
        return redirect()
            ->route('employees.show', $employee);

    }


}
