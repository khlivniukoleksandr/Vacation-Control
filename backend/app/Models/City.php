<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Employee;


class City extends Model
{
    protected $fillable = [
        'name'
    ];
    
    public function employees(){
        return $this->hasMany(Employee::class);
    }
    public $timestamps = false;

}
