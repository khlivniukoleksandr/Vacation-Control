@extends('app')
@section('content')
<div class="flex">
    <div class=sidebar>
        @include('includes.sidebar')
    </div>
    <div class="main-content">
    @include('employees.form-create', ['employee' => new \App\Models\Employee()])
    </div>
    </div>
@endsection
