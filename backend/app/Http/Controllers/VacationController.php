<?php

namespace App\Http\Controllers;

use App\Http\Requests\VacationUsageRequest;
use App\Mail\VacationRequestCreated;
use App\Mail\VacationUpdateStatus;
use App\Models\AccrualVacation;
use App\Models\Employee;
use App\Models\User;
use App\Models\VacationUsage;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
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

    $overlapExists = VacationUsage::where('employee_id', $user->employee->id)
    ->where(function ($query) use ($start, $end) {
        $query->whereBetween('start_date', [$start, $end])
              ->orWhereBetween('end_date', [$start, $end])
              ->orWhere(function ($q) use ($start, $end) {
                  $q->where('start_date', '<=', $start)
                    ->where('end_date', '>=', $end);
              });
    })
    ->exists();

if ($overlapExists) {
    return redirect()->back()
        ->with('alert', 'This period overlaps with an existing vacation.');

}



    $vacation = VacationUsage::create([
        'employee_id' => $user->employee->id,
        'start_date' => $start,
        'end_date' => $end,
        'status' => $request->validated('status') ?? 'requested',
        'hours_used' => $hoursUsed,
        'comment' => $request->comment,
    ]);

    $adminEmails = User::where('role', 'admin')
    ->where('email', '!=', 'admin@admin.com')
    ->pluck('email')
    ->toArray();

    if ($user->role !== 'admin') {
        Mail::to($adminEmails)
        ->send(new VacationRequestCreated($vacation));
    }



    return redirect()->back();


}
    public function updateStatus(Request $request, Employee $employee, VacationUsage $usage)
    {

        if ($usage->employee_id !== $employee->id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'status' => 'required|in:requested,confirmed,declined',
        ]);
        $newStatus = $request->status;

        if ($newStatus === 'confirmed' && $usage->status !== 'confirmed') {
        // Видалення записів у WorkSchedule

        $startDate = $usage->start_date;
        $endDate = $usage->end_date;

        WorkSchedule::where('employee_id', $usage->employee_id)
            ->whereBetween('date', [$startDate, $endDate])
            ->delete();
    }

        $usage->update(['status' => $request->status]);

        $employeeUser = $employee->user;

        if ($employeeUser && $employeeUser->email) {
            Mail::to($employeeUser->email)->send(new VacationUpdateStatus($usage));
        }

        return redirect()->back();
    }

    public function storeVacationAccrual(Request $request, Employee $employee)
    {

        $request->validate([
            'vacation_hours' => 'required|numeric',
        ]);

        // Створення нового запису про нарахування/списання відпустки
        AccrualVacation::create([
            'employee_id' => $employee->id,
            'vacation_hours' => $request->input('vacation_hours'),
            'added_at' => now(),
            'comment' => $request->input('comment', 'Manual adjustment'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Vacation accrual record created successfully.',
        ]);
    }

    public function showUserVacation(Request $request)
    {
        $user = Auth::user();
        $employee = $user->employee;


        if (!$employee) {
            return redirect()->back()->with('error', 'Employee data not found.');
        }


        $vacationUsages = VacationUsage::where('employee_id', $employee->id)
            ->orderBy('start_date', 'desc')
            ->paginate(5);

        return view('user_page.user-vacations', [
            'employee' => $employee,
            'vacationUsages' => $vacationUsages,
        ]);
    }
}
