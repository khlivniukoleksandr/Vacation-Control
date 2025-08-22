@extends('layouts.app')

@section('content')

<h2>Upload document for employee: {{$employee->full_name}}</h2>
<a href="{{ route('employees.show', $employee->id) }}"><- Back to employee</a>

<form method="POST" action="{{ route('employees.documents.store', $employee->id) }}" enctype="multipart/form-data">
@csrf
<label>File Name
    <input type="text" name="file_name" id="file_name">
    @error('file_name')
    <div>{{ $message }}</div>
    @enderror

</label>

<label>Choose File
    <input type="file" name="document" required>
    @error('document')
    <div>{{ $message }}</div>
    @enderror
</label>

<label>Category
    <select name="category" required>
        <option value="general">General</option>
        <option value="monthly">Monthly</option>
    </select>
</label>

<button type="submit">Submit</button>
</form>
@endsection