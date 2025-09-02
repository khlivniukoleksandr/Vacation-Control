@extends('app')
@section('content')
<div class="all-content">
    <div class=sidebar>
        @include('includes.sidebar')
    </div>
    <div class="main-content">
        <h2 class="detail-title">Create new employee</h2>
    @include('employees.form-create', ['employee' => new \App\Models\Employee()])
    </div>
    </div>
@endsection
