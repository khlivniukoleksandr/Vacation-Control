<?php

namespace App\Jobs;

use App\Models\Employee;
//use Illuminate\Contracts\Queue\ShouldQueue;
//use Illuminate\Foundation\Queue\Queueable;

class AccrualDailyVacationJob //implements ShouldQueue
{
    //use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        foreach (Employee::all() as $employee) {
        $employee->accrualDailyVacation();
        }

    }
}
