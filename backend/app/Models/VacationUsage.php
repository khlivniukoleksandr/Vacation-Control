<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;


class VacationUsage extends Model
{
    protected $fillable = [
        'employee_id',
        'start_date',
        'end_date',
        'status',
        'hours_used',
        'comment',
    ];

    protected $casts = [
        'employee_id' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'hours_used' => 'integer',
    ];

    public function employee(){
        return $this->belongsTo(Employee::class);
    }

    public $timestamps = true;
}
