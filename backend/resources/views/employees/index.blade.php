@extends('layouts.app')
@section('content')
<a href="{{route('home')}}" class="link">Back to home page</a>
        <h1>List of Employees</h1>
        <form method="GET" action="{{ route('employees.index') }}">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search">
        <button type="submit">Search</button>
        </form>
        <a href="{{route('employees.create')}}" class="button button-edit">Add</a>
        @if ($employees->isNotEmpty())
            <ul class="employees-list">
            @foreach ($employees as $employee)
            <li class="employees-list-card">
            <a href="{{route('employees.show', $employee->id)}}">
            <p class="link">{{ $employee->full_name }}</p>
            </a>
            <p>{{ $employee->hiring_date->format('Y-m-d') }}</p>
            <p>{{ $employee->isPermanentContract()}}</p>
            <p>{{ $employee->usedVacationDays() }} / {{ floor($employee->vacation_days) }} days</p>
           </li>
            @endforeach
        </ul>
        @else 
            <h2>No employees</h2>
        @endif

        {{ $employees->links() }}



</body>
@endsection