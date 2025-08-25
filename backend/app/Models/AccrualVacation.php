<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;


class AccrualVacation extends Model
{
    protected $fillable = [
        'employee_id',
        'vacation_hours',
        'added_at',
        'comment',
    ];

    protected $casts = [
        'employee_id' => 'integer',
        'vacation_hours' => 'string',
        'added_at' => 'datetime',
    ];
    protected $attributes = [
        'vacation_hours' => 0,
    ];

    public function employee(){
        return $this->belongsTo(Employee::class);
    }

    public $timestamps = false;

}
