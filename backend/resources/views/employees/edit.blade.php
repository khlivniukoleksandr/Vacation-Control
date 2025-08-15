@extends('layouts.app')

@section('content')
<h2>Edit Employee {{$employee->full_name}}</h2>
<a href="{{route('employees.show', $employee->id)}}">Back</a>
<form method="POST" action="{{ route('employees.update', $employee) }}" class="form-create">
    @csrf
    @method('PUT')
    @include('employees.form', ['employee' => $employee])
</form>
@endsection
