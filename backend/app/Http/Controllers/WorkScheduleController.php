<?php

namespace App\Http\Controllers;

use App\Http\Requests\WorkScheduleRequest;
use App\Mail\ScheduleUpdatedMail;
use App\Mail\WorkSchedulePublished;
use App\Models\Employee;
use App\Models\User;
use App\Models\VacationUsage;
use App\Models\WorkSchedule;
use App\Models\PublishedWeek; 
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;

class WorkScheduleController extends Controller
{

    public function index(Request $request)
    {
        $user = User::with('employee')->find(Auth::id());

        if (!$user) {
            return redirect()->route('login');
        }

        $isAdmin = $user->role === 'admin';

        $currentDate = $request->input('date') ? Carbon::parse($request->input('date')) : Carbon::now();
        $startOfWeek = $currentDate->startOfWeek(Carbon::MONDAY);
        $endOfWeek = $startOfWeek->clone()->addDays(6);
        $startOfWeekString = $startOfWeek->toDateString();


        $publicationRecord = PublishedWeek::where('start_of_week', $startOfWeekString)->first();
        $isWeekPublished = $publicationRecord && $publicationRecord->published_at !== null;


        $hasDraftChanges = false;
        if ($isAdmin) {

            $lastScheduleUpdate = WorkSchedule::whereBetween('date', [$startOfWeek, $endOfWeek])
                ->max('updated_at');

            if ($lastScheduleUpdate) {
                if (!$isWeekPublished) {

                    $hasDraftChanges = true;
                } elseif ($publicationRecord->published_at->lt($lastScheduleUpdate)) {

                    $hasDraftChanges = true;
                }
            }
        }

        $hasUnpublishedSchedules = $hasDraftChanges;

        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = $startOfWeek->clone()->addDays($i);
        }

        if (!$isAdmin) {
            if (!$isWeekPublished) {

                $employees = collect(); 
                $workSchedules = collect();
                $vacations = collect(); 
            } else {

                if ($user->employee) {
                    $employees = collect([$user->employee]);
                    $workSchedules = WorkSchedule::where('employee_id', $user->employee->id)
                        ->whereBetween('date', [$startOfWeek, $endOfWeek])
                        ->get();
                    $vacations = VacationUsage::where('employee_id', $user->employee->id)->get();
                } else {
                    $employees = collect();
                    $workSchedules = collect();
                    $vacations = collect();
                }
            }
        } else {

            $employees = Employee::all();
            
            $workSchedules = WorkSchedule::whereBetween('date', [$startOfWeek, $endOfWeek])->get(); 
            $vacations = VacationUsage::all(); 
        }


        $calendarData = [];

        foreach ($employees as $employee) {
            $employeeData = [
                'id' => $employee->id,
                'full_name' => $employee->full_name,
                'daily_events' => [],
            ];

            foreach ($dates as $date) {
                $dayData = [
                    'date' => $date->toDateString(),
                    'total_hours' => 0,
                    'schedules' => [],
                    'vacations' => [],
                ];

                $schedulesForDay = $workSchedules
                    ->where('employee_id', $employee->id)
                    ->where('date', $date->toDateString());

                foreach ($schedulesForDay as $schedule) {
                    $dayData['schedules'][] = [
                        'start_time' => Carbon::parse($schedule->start_time)->format('H:i'),
                        'end_time' => Carbon::parse($schedule->end_time)->format('H:i'),
                    ];
                    $startTime = Carbon::parse($schedule->start_time);
                    $endTime = Carbon::parse($schedule->end_time);
                    $diffInMinutes = abs($endTime->diffInMinutes($startTime));
                    $dayData['total_hours'] += $diffInMinutes / 60;
                }

                $vacationsForDay = $vacations
                    ->where('employee_id', $employee->id)
                    ->filter(function ($vacation) use ($date) {
                        $startDate = Carbon::parse($vacation->start_date)->startOfDay();
                        $endDate = Carbon::parse($vacation->end_date)->endOfDay();
                        return $date->between($startDate, $endDate);
                    });

                foreach ($vacationsForDay as $vacation) {
                    $dayData['vacations'][] = [
                        'status' => $vacation->status,
                    ];
                }

                $employeeData['daily_events'][] = $dayData;
            }
            $calendarData[] = $employeeData;
        }


        return view('work_schedule.index', [
            'user' => $user,
            'dates' => $dates,
            'currentDate' => $currentDate->toDateString(),
            'calendarData' => $calendarData,
            'hasUnpublishedSchedules' => $hasUnpublishedSchedules,
        ]);
    }

    public function storeOrUpdate(WorkScheduleRequest $request)
    {
        
        $employeeId = $request->input('employee_id');
        $date = $request->input('date');
        $startTime = $request->input('start_time');
        $endTime = $request->input('end_time');

        $isVacationConfirmed = $this->isVacationConfirmed($employeeId, $date);

        if ($isVacationConfirmed) {

            $startTime = null;
            $endTime = null;
        }

        if (empty($startTime) && empty($endTime)) {

            WorkSchedule::where('employee_id', $employeeId)
                ->where('date', $date)
                ->delete();

            return response()->json(['message' => 'Schedule successfully deleted.', 'schedule' => null]);
        }


        $schedule = WorkSchedule::updateOrCreate(
            [
                'employee_id' => $employeeId,
                'date' => $date,
            ],
            [
                'start_time' => $startTime,
                'end_time' => $endTime,
            ]
        );

        if ($schedule->start_time && $schedule->end_time) {
            try {
                $start = Carbon::parse($schedule->start_time);
                $end = Carbon::parse($schedule->end_time);
                if ($end->lessThan($start)) {
                    $end->addDay();
                }
                $hours = $start->diffInMinutes($end) / 60;
                $schedule->total_hours = number_format($hours, 2, '.', '');
            } catch (\Exception $e) {
                return response()->json(['message' => 'Incorrect time format.'], 422);
            }
        } else {

            $schedule->total_hours = null;
        }

        $schedule->save();


        return response()->json([
            'message' => 'Schedule successfully saved.',
            'schedule' => $schedule,
            'total_hours' => $schedule->total_hours,
        ]);
    }

    public function publish(Request $request)
    {

        $request->validate(['date' => 'required|date']);

        $currentDate = Carbon::parse($request->input('date'));
        $startOfWeek = $currentDate->startOfWeek(Carbon::MONDAY)->toDateString();
        $endOfWeek = $currentDate->clone()->addDays(6)->toDateString();
        
        // Створення/ оговлення запису у таблиці published_weeks
        $publicationRecord = PublishedWeek::updateOrCreate(
            ['start_of_week' => $startOfWeek],
            ['published_at' => now()]
        );

        
        $workSchedules = WorkSchedule::whereBetween('date', [$startOfWeek, $endOfWeek])
            ->with('employee.user')
            ->get();
            
        $schedulesByEmployee = $workSchedules->groupBy('employee_id');

        // Відправка листа про публікацію
        foreach ($schedulesByEmployee as $employeeId => $schedules) {
            $employee = $schedules->first()->employee;

            if ($employee && $employee->user && !empty($employee->user->email)) {

                Mail::to($employee->user->email)->send(new WorkSchedulePublished($schedules, $employee));
            }
        }

        
        return response()->json([
            'message' => 'The entire week schedule has been successfully published!',
        ]);
        //
    }
    
    public function saveMultipleSchedules(Request $request)
    {
        $request->validate([
            'schedules' => 'required|array',
            'schedules.*.employee_id' => 'required|exists:employees,id',
            'schedules.*.date' => 'required|date_format:Y-m-d',
            'schedules.*.start_time' => 'nullable|date_format:H:i',
            'schedules.*.end_time' => 'nullable|date_format:H:i',
        ]);

        $schedulesData = $request->input('schedules');
        
        if (empty($schedulesData)) {
            return response()->json(['success' => true]);
        }

        $firstDate = Carbon::parse($schedulesData[0]['date'])->startOfWeek(Carbon::MONDAY);
        $lastDate = Carbon::parse($schedulesData[0]['date'])->endOfWeek(Carbon::SUNDAY);
        $employeeIds = collect($schedulesData)->pluck('employee_id')->unique();
        
        DB::beginTransaction();
        try {
            WorkSchedule::whereIn('employee_id', $employeeIds)
                ->whereBetween('date', [$firstDate, $lastDate])
                ->delete();

            $newSchedules = [];
            foreach ($schedulesData as $scheduleData) {
                $employeeId = $scheduleData['employee_id'];
                $date = $scheduleData['date'];
                $startTime = $scheduleData['start_time'];
                $endTime = $scheduleData['end_time'];

                if ($this->isVacationConfirmed($employeeId, $date)) {
                    continue;
                }

                if (empty($startTime) || empty($endTime)) {
                    continue;
                }

                try {
                    $start = Carbon::parse($startTime);
                    $end = Carbon::parse($endTime);
                    if ($end->lessThan($start)) {
                        $end->addDay();
                    }
                    $totalHours = number_format($start->diffInMinutes($end) / 60, 2, '.', '');

                    $newSchedules[] = [
                        'employee_id' => $scheduleData['employee_id'],
                        'date' => $scheduleData['date'],
                        'start_time' => $startTime,
                        'end_time' => $endTime,
                        'total_hours' => $totalHours,
                        'created_at' => now(),
                        'updated_at' => now(), 
                    ];
                } catch (\Exception $e) {
                    continue;
                }
            } 

            if (!empty($newSchedules)) {
                WorkSchedule::insert($newSchedules);
            }

            DB::commit();
            return response()->json(['success' => true]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'error' => 'An error occurred while saving schedules: ' . $e->getMessage()
            ], 500);
        }
    }
    
    /**
     * @param int $employeeId
     * @param string $date
     * @return bool
     */
    private function isVacationConfirmed(int $employeeId, string $date): bool
    {
        return VacationUsage::where('employee_id', $employeeId)
            ->where('status', 'confirmed')
            ->whereDate('start_date', '<=', $date)
            ->whereDate('end_date', '>=', $date)
            ->exists();
    }
}