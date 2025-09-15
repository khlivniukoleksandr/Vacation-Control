<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkScheduleRequest;
use App\Mail\ScheduleUpdatedMail;

use App\Mail\WorkSchedulePublished;
use App\Models\Employee;
use App\Models\VacationUsage;
use App\Models\WorkSchedule;
use Carbon\Carbon;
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

        $start = Carbon::createFromFormat('H:i', $data['start_time']);
        $end = Carbon::createFromFormat('H:i', $data['end_time']);

        $schedule->total_hours = round($end->diffInMinutes($start) / 60, 2);

        $employee = $schedule->employee;
        
        $schedule->save();

        if (!$schedule->published_at || $schedule->updated_at > $schedule->published_at) {
            Mail::to($employee->user->email)->send(new ScheduleUpdatedMail($schedule));
            $schedule->published_at = now();
            $schedule->save();
        }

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
        $workSchedules = WorkSchedule::where('is_published', false)->get();

        $schedulesByEmployee = $workSchedules->groupBy('employee_id');
        foreach ($schedulesByEmployee as $employeeId => $schedules) {
            $employee = Employee::find($employeeId);
            if ($employee && $employee->user && !empty($employee->user->email)) {
                    Mail::to($employee->user->email)->send(new WorkSchedulePublished($schedules, $employee));
                                    foreach ($schedules as $schedule) {
                    $schedule->is_published = true;
                    $schedule->published_at = now();
                    $schedule->save();
                }

            }
        }
        return response()->json([
            'message' => 'The schedule has been successfully published!',
        ]);
    }
}
