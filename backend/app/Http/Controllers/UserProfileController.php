<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;


class UserProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $employee = $user->employee;

        $generalDocuments = $user->employee->documents->where('category', 'general');
        $monthlyDocuments = $user->employee->documents->where('category', 'monthly');
        $vacationUsages = $user->employee->vacationUsages()->orderBy('created_at', 'desc')->paginate(5);



        return view('user_page.profile', compact(
            'user',
            'employee',
            'generalDocuments',
            'monthlyDocuments',
            'vacationUsages'
        ));
    }
}
