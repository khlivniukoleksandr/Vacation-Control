<?php

namespace App\Http\Controllers;
use App\Http\Requests\ContactInfoRequest;
use App\Models\Employee;

use Illuminate\Http\Request;

class ContactInfoController extends Controller
{
    public function store(ContactInfoRequest $request, Employee $employee)
{
    $employee->contactInfos()->create($request->validated());

    return redirect()->route('employees.show', $employee);
}

}
