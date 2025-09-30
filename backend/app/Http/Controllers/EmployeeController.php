<?php

namespace App\Http\Controllers;

use App\Mail\EmployeeAccountCreated;
use App\Models\Employee;
use App\Http\Requests\EmployeeRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        $totalEmployees = Employee::count();
        $perPage = $request->input('per_page', 6);
        $perPage = min(25, max(6, (int)$perPage));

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
            ->paginate($perPage);

        return view("employees.list-employees", compact("employees"));
    }



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::doesntHave('employee')->get();

        $employee = new Employee();
        return view('employees.create', compact('employee', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EmployeeRequest $request)
    {
        $validated = $request->validated();
        $rawPassword = $validated['password'];
        if ($request->hasFile('avatar')) {
            $path = $request->file('avatar')->store('avatars', 'public');
            $validated['avatar'] = $path;
        }

        DB::transaction(function () use ($validated, $request, $rawPassword) {
            $user = User::create([
                'email' => $validated['email'],
                'password' => Hash::make($rawPassword),
            ]);

            $employee = Employee::create(array_merge($validated, [
                'user_id' => $user->id,
            ]));

            $employee->contactInfos()->createMany($request->input('contact_info', []));
            if ($user && $user->email) {
                Mail::to($user->email)->send(new EmployeeAccountCreated($employee, $rawPassword));
            }
        });


        return redirect()->route('employees.index');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $employee = Employee::with(['documents', 'contactInfos'])->findOrFail($id);

        $users = User::doesntHave('employee')
            ->orWhere('id', $employee->user_id)
            ->get();

        $generalDocuments = $employee->documents->where('category', 'general');
        $monthlyDocuments = $employee->documents->where('category', 'monthly');


        $vacationUsages = $employee->vacationUsages()
            ->orderBy('start_date', 'desc')
            ->paginate(5, ['*'], 'vacation_page');


        $accrualsAndWriteOffs = $employee->accrualVacations()
            ->whereRaw('ABS(vacation_hours) >= ?', [4])
            ->orderBy('added_at', 'desc')
            ->paginate(5);


        return view('employees.detail', compact(
            'employee',
            'users',
            'generalDocuments',
            'monthlyDocuments',
            'vacationUsages',
            'accrualsAndWriteOffs',
        ));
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
    public function update(EmployeeRequest $request, string $id)
    {
        $employee = Employee::findOrFail($id);

        $validated = $request->validated();
        if ($request->hasFile('avatar')) {
        if ($employee->avatar) {
            Storage::disk('public')->delete($employee->avatar);
        }
        
        $path = $request->file('avatar')->store('avatars', 'public');
        $validated['avatar'] = $path;
    }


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
        return redirect()->route('employees.list-employees');
    }
}
