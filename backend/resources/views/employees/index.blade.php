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
            <p>{{ $employee->date_of_birth}}</p>
            <p>{{ $employee->passport_expiration_date}}</p>
            <p>{{ number_format($employee->vacation_days ?? 0, 2) }} / {{ number_format($employee->total_vacation_days, 2) }} days</p>
           </li>
            @endforeach
        </ul>
        @else 
            <h2>No employees</h2>
        @endif

        {{ $employees->links() }}



</body>
@endsection