<?php

namespace App\Http\Controllers;

use App\Http\Requests\DocumentRequest;
use App\Models\Document;
use App\Models\Employee;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function store(DocumentRequest $request, Employee $employee){

        $file = $request->file('document');
        $path = $file->store('documents', 'public');
        $employee->documents()->create([
            'file_name' => $request->file_name,
            'file_path' => $path,
            'category' => $request->category,
            'added_at' => now(),
        ]);
        return redirect()->route('employees.show', $employee);
    }
    public function create(Employee $employee)
    {
        return view('documents.create', compact('employee'));
    }

    public function destroy(string $employeeId, string $documentId)
{
    $employee = Employee::findOrFail($employeeId);
    $document = $employee->documents()->findOrFail($documentId);
    $document->delete();

    return redirect()->route('employees.show', $employee->id);
}

}
