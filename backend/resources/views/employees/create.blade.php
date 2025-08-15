@extends('layouts.app')
@section('content')
    <h2>Create new employee</h2>

    <a href="{{route('employees.index')}}"><- Back</a>
    <form action="{{route('employees.store')}}" method="POST" class="form-create">
        @csrf
    @include('employees.form', ['employee' => new \App\Models\Employee()])
    </form>
@endsection
