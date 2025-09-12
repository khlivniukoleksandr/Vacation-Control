<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkScheduleRequest;
use App\Models\Employee;
use App\Models\VacationUsage;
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
        $workSchedules = WorkSchedule::all();
        $vacations = VacationUsage::all();

        return view('work_schedule.index', [
            'resourcesJson' => $employees->toJson(),
            'workSchedulesJson' => $workSchedules->toJson(),
            'vacationsJson' => $vacations->toJson(),
        ]);
    }

    public function store(WorkScheduleRequest $request)
    {
        $data = $request->validated();

        $start = \Carbon\Carbon::parse($data['start_time']);
        $end = \Carbon\Carbon::parse($data['end_time']);

        $hours = $end->diffInMinutes($start) / 60;

        WorkSchedule::create([
            'employee_id' => $data['employee_id'],
            'date' => $data['date'],
            'start_time' => $data['start_time'],
            'end_time' => $data['end_time'],
            'total_hours' => round($hours, 2),
        ]);

        return redirect()->back();
    }

    public function update(WorkScheduleRequest $request, string $id)
    {
        $data = $request->validated();
        
        $schedule = WorkSchedule::findOrFail($id);
        
        $schedule->start_time = $data['start_time'];
        $schedule->end_time = $data['end_time'];
        $schedule->total_hours = (strtotime($data['end_time']) - strtotime($data['start_time'])) / 3600;
        $schedule->save();
        

        return redirect()->route('calendar.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $schedule = WorkSchedule::findOrFail($id);
        $schedule->delete();
        
        return redirect()->route('calendar.index');
    }
}
