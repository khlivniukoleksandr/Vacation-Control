<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublishedWeek extends Model
{
    use HasFactory;
    protected $fillable = ['start_of_week', 'published_at'];
    protected $casts = [
        'start_of_week' => 'date', 
        'published_at' => 'datetime',
    ];
}
