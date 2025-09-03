<?php

namespace App\Http\Controllers;

use App\Http\Requests\VacationUsageRequest;
use App\Mail\VacationRequestCreated;
use App\Mail\VacationUpdateStatus;
use App\Models\Employee;
use App\Models\VacationUsage;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Mail;



class VacationController extends Controller
{

    public function createUsage(Employee $employee)
    {
        $user = Auth::user();
        return view('employees.vacations-usage', compact('employee', 'user'));
    }


    public function storeUsage(VacationUsageRequest $request, Employee $employee)
    {

        $start = Carbon::parse($request->start_date);
        $end = Carbon::parse($request->end_date);
        $daysUsed = $start->diffInDays($end) + 1;
        $hoursUsed = $daysUsed * 24;



        VacationUsage::create([
            'employee_id' => $employee->id,
            'start_date' => $start,
            'end_date' => $end,
            'status' => $request->validated('status') ?? 'requested',
            'hours_used' => $hoursUsed,
            'comment' => $request->comment,
        ]);
        return redirect()->back();
    }

    public function storeUsageUser(VacationUsageRequest $request)
{

    $start = Carbon::parse($request->start_date);
    $end = Carbon::parse($request->end_date);
    $daysUsed = $start->diffInDays($end) + 1;
    $hoursUsed = $daysUsed * 24;
    $user = Auth::user();

    if (Carbon::today()->diffInDays($start) < 14) {
        throw ValidationException::withMessages([
            'start_date' => 'Vacation requests must be submitted at least 14 days in advance!'
        ]);
    }


    if ($user->role !== 'admin' && $start->lt(Carbon::today())) {
        throw ValidationException::withMessages([
            'start_date' => 'Vacation cannot be in the past!'
        ]);
    }


    $vacation = VacationUsage::create([
        'employee_id' => $user->employee->id,
        'start_date' => $start,
        'end_date' => $end,
        'status' => $request->validated('status') ?? 'requested',
        'hours_used' => $hoursUsed,
        'comment' => $request->comment,
    ]);

    $adminEmails = \App\Models\User::where('role', 'admin')
    ->pluck('email')
    ->toArray();

    if ($user->role !== 'admin') {
        Mail::to($adminEmails)
        ->send(new VacationRequestCreated($vacation));
    }


    return redirect()
        ->back();
}
    public function updateStatus(Request $request, Employee $employee, VacationUsage $usage)
    {

        if ($usage->employee_id !== $employee->id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:requested,confirmed,declined',
        ]);

        $usage->update(['status' => $request->status]);

        $employeeUser = $employee->user;

        if ($employeeUser && $employeeUser->email) {
            Mail::to($employeeUser->email)->send(new VacationUpdateStatus($usage));
        }

        return redirect()->back();
    }
}
