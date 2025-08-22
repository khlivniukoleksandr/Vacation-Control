@extends('layouts.app')

@section('content')
<div class="container">
<a href="{{route('employees.index')}}" class="link"><- Back to list</a>
<div class="employee-detail-buttons">
<h2>{{$employee->full_name}}'s card</h2>
<a href="{{route('employees.edit', $employee->id)}}" class="button button-edit">Edit info</a>
<form id="delete-form" action="{{ route('employees.destroy', $employee) }}" method="POST">
    @csrf
    @method('DELETE')
    <button type="submit" onclick="return confirm('Are you sure you want to delete the employee?')" class="btn-delete">Delete</button>
</form>
</div>

<ul>
    <li>First name: {{$employee->first_name}}</li>
    <li>Last name: {{$employee->last_name}}</li>
    <li>Date of birth: {{$employee->date_of_birth}}</li>
    <li>Place of birth: {{$employee->place_of_birth}}</li>
    <li>Sex: {{$employee->sex}}</li>
    <li>Hour per week {{$employee->hours_per_week}}</li>
    <li>Passport number: {{$employee->passport_number}}</li>
    <li>Passport end date: {{$employee->passport_expiration_date}}</li>
    <li>BSN: {{$employee->bsn}}</li>
    <li>Street, №: {{$employee->street}}</li>
    <li>Postcode: {{$employee->postcode}}</li>
    <li>City: {{$employee->city->name}}</li>
    <li>IBAN: {{$employee->iban}}</li>
    <li>NAME: {{$employee->name}}</li>
</ul>

{{-- Contacts --}}

<h3>Contacts</h3>
<button type="button" onclick="toggleContactForm()" class="button button-contacts">+ Add contact</button>

<div id="contact-form" style="display: none; margin-top: 1rem;">
    <form action="{{ route('employees.contact_infos.store', $employee) }}" method="POST">
        @csrf

        <label for="type">Тип контакту:</label>
        <select name="type" required>
            <option value="telephone">Tel</option>
            <option value="messenger">Messenger</option>
            <option value="email">Email</option>
        </select>

        <label for="contact">Контакт:</label>
        <input type="text" name="contact" maxlength="100" required>

        <button type="submit">Add</button>
    </form>
</div>
<ul class="contacts-list">
    @foreach ($employee->contactInfos as $info)
        <li class="contacts-list-item">
            {{ ucfirst($info->type) }}: {{ $info->contact }}

            <form action="{{ route('employees.contact_infos.destroy',
             ['employee' => $employee->id, 'contact_info' => $info->id]) }}"
                  method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">
                    <svg width="20" height="20" onclick="return confirm('Are you sure you want to delete the contact?')"
                    class="svg-delete">
                        <use href="/img/icons.svg#icon-bin"></use>
                    </svg>
                </button>
            </form>
        </li>
    @endforeach
</ul>


{{-- Documents --}}

<h3>Documents</h3>
<a href={{route('employees.documents.create', $employee->id)}} class="button button-edit">+ Add</a>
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
    onclick="return confirm('Are you sure you want to delete the document?')">
            <svg width="20" height="20" class="svg-delete">
            <use href="/img/icons.svg#icon-bin"></use>
            </svg>
    </button>
</form>
        </li>
    @empty
        <li>No general documents.</li>
    @endforelse
</ul>

<h3 class="doucments">Monthly Documents</h3>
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
    onclick="return confirm('Are you sure you want to delete the document?')">
            <svg width="20" height="20" class="svg-delete">
            <use href="/img/icons.svg#icon-bin"></use>
            </svg>
</button>

</form>
        </li>
    @empty
        <li>No monthly documents.</li>
    @endforelse
</ul>

<h3>Vacations</h3>
<a href="{{ route('vacations.accrual.create', $employee) }}" class="button">Add hours</a>

<p>Total: {{ $employee->vacation_days }} days ({{ $employee->vacation_hours }} hours)</p>
<button onclick="toggleVacationUsageForm()" class="button">
    Add vacation
</button>

<div id="vacation-usage-form" style="display: none;">
    <form method="POST" action="{{ route('vacations.usage.store', $employee) }}">
        @csrf
        @include('employees.vacations-usage')
    </form>
</div>
@foreach($employee->vacationUsages as $usage)
<div style="display: flex;gap: 10px;">
        <p>{{ $usage->start_date->format('d.m.Y') }} – {{ $usage->end_date->format('d.m.Y') }}</p>
        <p>Hours: {{ $usage->hours_used }}</p>
        <p>Confirmed: {{ $usage->confirmed ? 'Yes' : 'No' }}</p>
        <p>Comment: {{ $usage->comment }}</p>
</div>
@endforeach


<script>
    function toggleVacationUsageForm() {
        const form = document.getElementById('vacation-usage-form');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
</script>

<script>
    function toggleContactForm() {
        const form = document.getElementById('contact-form');
        form.style.display = form.style.display === 'none' ? 'block' : 'none';
    }
</script>
</div>
@endsection
