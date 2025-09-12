<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkScheduleRequest;
use App\Mail\WorkSchedulePublished;
use App\Models\Employee;
use App\Models\VacationUsage;
use App\Models\WorkSchedule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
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
        $schedule->total_hours = round($schedule->end_time->diffInMinutes($schedule->start_time) / 60, 2);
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

    public function publish(Request $request)
    {
        $workSchedules = WorkSchedule::all();

        $schedulesByEmployee = $workSchedules->groupBy('employee_id');
        foreach ($schedulesByEmployee as $employeeId => $schedules) {
            $employee = Employee::find($employeeId);
            if ($employee && $employee->user && !empty($employee->user->email)) {
                try {
                    Mail::to($employee->user->email)->send(new WorkSchedulePublished($schedules, $employee));
                } catch (\Exception $e) {
                    Log::error("Error to mail to employee: {$employeeId}: " . $e->getMessage());
                }
            }
            return response()->json([
                'message' => 'The schedule has been successfully published!',
            ]);

        }
    }
}
