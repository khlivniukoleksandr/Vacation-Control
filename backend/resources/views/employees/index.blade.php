@extends('layouts.app')
@section('content')
<a href="{{route('home')}}">Back to home page</a>
        <h1>List of Employees</h1>
        <a href="{{route('employees.create')}}">+ Add</a>
        @if ($employees->isNotEmpty())
            <ul class="employees-list">
            @foreach ($employees as $employee)
            <li class="employees-list-card">
            <p>{{ $employee->id }}</p>
            <a href="{{route('employees.show', $employee->id)}}">
            <p>{{ $employee->full_name }}</p>
            </a>
            <p>{{ $employee->date_of_birth}}</p>
            <p>{{ $employee->passport_expiration_date}}</p>

           </li>
            @endforeach
        </ul>
        @else 
            <h2>No employees</h2>
        @endif
</body>
@endsection