@extends('layouts.app')

@section('content')
<h2>{{$employee->full_name}}'s Detail

    <a href="{{route('employees.edit', $employee->id)}}">Edit info</a>
</h2>
<a href="{{route('employees.index')}}">Back to list</a>
<button onclick="document.getElementById('delete-form').submit()">Delete</button>

<form id="delete-form" action="{{ route('employees.destroy', $employee) }}" method="POST">
    @csrf
    @method('DELETE')
</form>

<ul>
    <li>First name: {{$employee->first_name}}</li>
    <li>Last name: {{$employee->last_name}}</li>
    <li>Date of birth: {{$employee->date_of_birth}}</li>
    <li>Place of birth: {{$employee->place_of_birth}}</li>
    <li>Sex: {{$employee->sex}}</li>
    <li>Passport number: {{$employee->passport_number}}</li>
    <li>Passport end date: {{$employee->passport_expiration_date}}</li>
    <li>BSN: {{$employee->bsn}}</li>
    <li>Street, №: {{$employee->street}}</li>
    <li>Postcode: {{$employee->postcode}}</li>
    <li>City: {{$employee->city->name}}</li>
    <li>IBAN: {{$employee->iban}}</li>
    <li>NAME: {{$employee->name}}</li>

</ul>
@endsection
