<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use App\Http\Requests\EmployeeRequest;

use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request){

        $totalEmployees = Employee::count();

        $employees = Employee::query()
        ->when($request->filled('search'), fn($q) => $q->fullName($request->search))
        ->when($request->filter === 'current', function ($q) {
        $q->where(function ($query) {
        $query->where('is_permanent', true)
              ->orWhere(function ($sub) {
                  $sub->whereNull('contract_end_date')
                      ->orWhere('contract_end_date', '>', now());
              });
    });
})


        ->orderBy('first_name')
        ->paginate(6);

        return view("employees.index", compact("employees"));
    }

    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $employee = new Employee();
        return view('employees.create', compact('employee'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request)
    {
        $employee = Employee::create($request->validated());

        foreach ($request->input('contact_info', []) as $contact){
            $employee->contactInfos()->create($contact);
        }

        return redirect()->route('employees.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::with('documents')->findOrFail($id);
        $generalDocuments = $employee->documents->where('category', 'general');
        $monthlyDocuments = $employee->documents->where('category', 'monthly');

        return view('employees.detail', compact('employee',
        'generalDocuments',
                   'monthlyDocuments'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('employees.edit', [
            'employee' => Employee::findOrFail($id),
        ]);
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(EmployeeRequest $request, string $id){
        $employee = Employee::findOrFail($id);

        $validated = $request->validated();

        $employee->update($validated);

        return redirect()->route('employees.show', $employee);
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        $employee->delete();
        return redirect()->route('employees.index');
    }
}
