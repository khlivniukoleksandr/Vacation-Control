<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \App\Models\Employee;
use App\Models\VacationUsage;
use Illuminate\Support\Carbon;

class HomeController extends Controller
{
    public function index()
{
    
    return view('home');
}

}
