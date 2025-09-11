<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkScheduleRequest;
use App\Models\Employee;
use App\Models\WorkSchedule;
use Illuminate\Http\Request;

class WorkScheduleController extends Controller
{

    public function index()
    {
        $employees = Employee::all()->map(function ($employee) {
            return [
                "id" => $employee->id,
                "title" => $employee->full_name,
            ];
        });
        return view('work_schedule.index', [
            'resourcesJson' => $employees->toJson()
        ]);
    }

    public function store(WorkScheduleRequest $request)
    {
        $data = $request->validated();

        $start = \Carbon\Carbon::createFromFormat('H:i', $data['start_time']);
        $end = \Carbon\Carbon::createFromFormat('H:i', $data['end_time']);
        $hours = $end->diffInMinutes($start) / 60;

        WorkSchedule::create([
            'employee_id' => $data['employee_id'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'total_hours' => round($hours, 2),
        ]);

        return redirect()->back();
    }
}
