<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;


class Document extends Model
{
    
    protected $fillable = [
        'employee_id',
        'category',
        'file_name',
        'file_path',
        'added_at',
    ];

    protected $casts = [
        'added_at' => 'datetime',
        'employee_id' => 'integer',
    ];

        public function employee(){
        return $this->belongsTo(Employee::class);
    }

    public $timestamps = false;

}
