@extends('layouts.app')

@section('content')
<h2>{{$employee->full_name}}'s Detail

    <a href="{{route('employees.edit', $employee->id)}}">Edit info</a>
</h2>
<a href="{{route('employees.index')}}">Back to list</a>

<form id="delete-form" action="{{ route('employees.destroy', $employee) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Are you sure you want to delete the employee?')">Delete</button>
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

<h3>Documents</h3>
<a href={{route('employees.documents.create', $employee->id)}}>+ Add</a>
<h3>General Documents</h3>
<ul>
    @forelse ($generalDocuments as $doc)
        <li style="display: flex;gap: 10px;align-items: center;">
            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank">
                {{ $doc->file_name }}
            </a>
        <p>{{$doc->added_at}}</p>
<form id="delete-form-{{ $doc->id }}"
      action="{{ route('employees.documents.destroy', ['employee' => $employee->id, 'document' => $doc->id]) }}"
      method="POST">
    @csrf
    @method('DELETE')
    <button type="submit"
    onclick="return confirm('Are you sure you want to delete the document?')">Delete</button>
</form>
        </li>
    @empty
        <li>No general documents.</li>
    @endforelse
</ul>

<h3>Monthly Documents</h3>
<ul>
    @forelse ($monthlyDocuments as $doc)
        <li style="display: flex;gap: 10px;align-items: center;">
            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank">
                {{ $doc->file_name }}
            </a>

        <p>{{$doc->added_at}}</p>
<form id="delete-form-{{ $doc->id }}"
      action="{{ route('employees.documents.destroy', ['employee' => $employee->id, 'document' => $doc->id]) }}"
      method="POST">
    @csrf
    @method('DELETE')
    <button type="submit"
    onclick="return confirm('Are you sure you want to delete the document?')">Delete</button>
</form>
        </li>
    @empty
        <li>No monthly documents.</li>
    @endforelse
</ul>

@endsection
