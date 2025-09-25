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

        $showModal = false;
        $modalMessage = null;

        $generalDocuments = collect();
        $monthlyDocuments = collect();
        $vacationUsages = null;


        if (!$employee) {
            $showModal = true;
            $modalMessage = 'Your profile is not yet linked to an employee. Please contact your administrator.';
        }

        if ($employee) {
            $generalDocuments = $employee->documents->where('category', 'general');
            $monthlyDocuments = $employee->documents->where('category', 'monthly');
            $vacationUsages = $employee->vacationUsages()->orderBy('created_at', 'desc')->paginate(5);
        }

        $accrualsAndWriteOffs = $employee->accrualVacations()
            ->whereRaw('ABS(vacation_hours) >= ?', [4]) 
            ->orderBy('added_at', 'desc')
            ->paginate(5); 



        return view('user_page.profile', compact(
            'user',
            'employee',
            'generalDocuments',
            'monthlyDocuments',
            'vacationUsages',
            'showModal',
            'accrualsAndWriteOffs',
            'modalMessage'

        ));
    }
}
