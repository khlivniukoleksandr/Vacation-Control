<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContactInfo extends Model
{
    protected $fillable = [
        'employee_id',
        'type',
        'contact',
    ];

    protected $casts = [
        'employee_id' => 'integer',
    ];

    public function employee(){
        return $this->belongsTo(Employee::class);
    }

    public $timestamps = false;

}
