<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;


class AccrualVacation extends Model
{
    protected $fillable = [
        'employee_id',
        'vacation_days',
        'added_at',
        'comment',
    ];

    protected $casts = [
        'employee_id' => 'integer',
        'vacation_days' => 'integer',
        'added_at' => 'date',
    ];

    public function employee(){
        return $this->belongsTo(Employee::class);
    }

    public $timestamps = false;

}
