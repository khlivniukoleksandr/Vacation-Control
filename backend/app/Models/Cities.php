<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cities extends Model
{
    protected $fillable = [
        'name'
    ];
    
    public function employees(){
        return $this->hasMany(Employee::class);
    }
    public $timestamps = false;

}
