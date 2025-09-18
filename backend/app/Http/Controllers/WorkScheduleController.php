<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkScheduleRequest;
use App\Mail\ScheduleUpdatedMail;

use App\Mail\WorkSchedulePublished;
use App\Models\Employee;
use App\Models\User;
use App\Models\VacationUsage;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
        $user = User::with('employee')->find(Auth::id());
        $workSchedules = WorkSchedule::all();
        $vacations = VacationUsage::all();

        return view('work_schedule.index', [
            'user' => $user,
            'resourcesJson' => $employees->toJson(),
            'workSchedulesJson' => $workSchedules->toJson(),
            'vacationsJson' => $vacations->toJson(),
        ]);
    }

    public function store(WorkScheduleRequest $request)
{
    $validatedData = $request->validated();
    
    if ($validatedData['end_time'] <= $validatedData['start_time']) {
         return response()->json(['message' => 'End time must be after start time.'], 422);
    }
    
    $start = new \DateTime($validatedData['start_time']);
    $end = new \DateTime($validatedData['end_time']);
    $diff = $start->diff($end);
    $totalHours = $diff->h + $diff->i / 60;

    $schedule = WorkSchedule::create(array_merge($validatedData, [
        'total_hours' => number_format($totalHours, 2),
    ]));

    return response()->json([
        'message' => 'Schedule created successfully',
        'schedule_id' => $schedule->id,
        'total_hours' => $schedule->total_hours,
    ], 201);
}

public function update(WorkScheduleRequest $request, string $id)
{
    $data = $request->validated();
    $schedule = WorkSchedule::findOrFail($id);
    
    $schedule->fill($data);

    if ($schedule->start_time && $schedule->end_time) {
        try {
            $start = Carbon::parse($schedule->start_time);
            $end = Carbon::parse($schedule->end_time);

            if ($end->lessThanOrEqualTo($start)) {
                return response()->json(['message' => 'End time must be after start time.'], 422);
            }

            $hours = $start->diffInMinutes($end) / 60;
            $schedule->total_hours = number_format($hours, 2, '.', '');
        } catch (\Exception $e) {
            return response()->json(['message' => 'Invalid time format.'], 422);
        }
    } else {
        $schedule->total_hours = null;
    }
    
    $schedule->save();


    if ($schedule->is_published) {
        $employee = $schedule->employee;

        if ($employee && $employee->user && $employee->user->email) {
            Mail::to($employee->user->email)->send(new ScheduleUpdatedMail($schedule));
        }
    }
    
    return response()->json([
        'message' => 'Schedule updated successfully',
        'schedule_id' => $schedule->id,
        'total_hours' => $schedule->total_hours,
    ]);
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
