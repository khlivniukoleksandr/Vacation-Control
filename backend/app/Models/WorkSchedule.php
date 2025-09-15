<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkSchedule extends Model
{
    protected $fillable = [
        'employee_id',
        'start_time',
        'end_time',
        'total_hours',
        'date',
        'published_at',
    ];

    protected $casts = [
        'employee_id' => 'integer',
        'start_time' => 'datetime:H:i:s',
        'end_time' => 'datetime:H:i:s',
        'total_hours' => 'decimal:2',
        'published_at' => 'datetime',
    ];

    public function employee(){
        return $this->belongsTo(Employee::class);
    }
}
