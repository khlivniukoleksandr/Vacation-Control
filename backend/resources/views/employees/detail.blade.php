@extends('layouts.app')

@section('content')

<a href="{{route('employees.index')}}" class="link"><- Back to list</a>
<h2>{{$employee->full_name}}'s card</h2>
<div x-data="{ editing: false }">
    <button @click = "editing = !editing" class="button button-edit">
        <span x-show="!editing">Edit info</span>
        <span x-show="editing">Cancel</span>
    </button>
    <form x-show="editing" id="delete-form" action="{{ route('employees.destroy', $employee) }}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('Are you sure you want to delete the employee?')" class="btn-delete">Delete</button>
    </form>
    
    <form method="POST" action="{{ route('employees.update', $employee) }}" 
        x-data="cityHandler('{{ csrf_token() }}', '{{ old('city_name', optional($employee->city)->name) }}', '{{ old('city_id', $employee->city_id ?? '') }}')"
        @submit.prevent="handleSubmit">
        @csrf
        @method('PUT')

        <ul>
            <li>
                First name:
                <span x-show="!editing">{{ $employee->first_name }}</span>
                <input x-show="editing" type="text" name="first_name" value="{{ $employee->first_name }}">
            </li>

            <li>
                Last name:
                <span x-show="!editing">{{ $employee->last_name }}</span>
                <input x-show="editing" type="text" name="last_name" value="{{ $employee->last_name }}">
            </li>

            <li>
                Date of birth:
                <span x-show="!editing">{{$employee->date_of_birth}}</span>
                <input x-show="editing" type="date" name="date_of_birth" value="{{ \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d') }}">
            </li>

            <li>
                Place of birth:
                <span x-show="!editing">{{$employee->place_of_birth}}</span>
                <input x-show="editing" type="text" name="place_of_birth" value="{{$employee->place_of_birth}}">
            </li>

            <li>
                Gender:
                <span x-show="!editing">{{$employee->sex}}</span>
                <select x-show="editing" name="sex">
                    <option value="M">M</option>
                    <option value="F">F</option>
                </select>
            </li>

            <li>
                Hiring date:
                <span x-show="!editing">{{$employee->hiring_date}}</span>
                <input x-show="editing" type="date" name="hiring_date" value="{{ \Carbon\Carbon::parse($employee->hiring_date)->format('Y-m-d') }}">
            </li>

            <li>
                Contract end date:
                <span x-show="!editing">{{$employee->isPermanentContract()}}</span>
                <label x-show="editing">Is permanent
                <input type="hidden" name="is_permanent" value="0">
                <input type="checkbox" name="is_permanent" value="1"
                {{ old('is_permanent', $employee->is_permanent) ? 'checked' : '' }}>
                </label>
                <input x-show="editing" type="date" name="contract_end_date" value="{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('Y-m-d') }}">
            </li>

            <li>
                Hours per week:
                <span x-show="!editing">{{$employee->hours_per_week}}</span>
                <input x-show="editing" type="number" name="hours_per_week" value="{{$employee->hours_per_week}}">
            </li>

            <li>
                Passport number:
                <span x-show="!editing">{{$employee->passport_number}}</span>
                <input x-show="editing" type="text" name="passport_number" value="{{$employee->passport_number}}">
            </li>

            <li>
                Passport end date:
                <span x-show="!editing">{{$employee->passport_expiration_date}}</span>
                <input x-show="editing" type="date" name="passport_expiration_date" value="{{ \Carbon\Carbon::parse($employee->passport_expiration_date)->format('Y-m-d') }}">
            </li>

            <li>
                BSN:
                <span x-show="!editing">{{$employee->bsn}}</span>
                <input x-show="editing" type="text" name="bsn" value="{{$employee->bsn}}">
            </li>

            <li>
                Street, №:
                <span x-show="!editing">{{$employee->street}}</span>
                <input x-show="editing" type="text" name="street" value="{{$employee->street}}">
            </li>

            <li>
                Postcode:
                <span x-show="!editing">{{$employee->postcode}}</span>
                <input x-show="editing" type="text" name="postcode" value="{{$employee->postcode}}">
            </li>

            <li>City:
                <span x-show="!editing">{{ $employee->city->name }}</span>
                <div x-show="editing">
                <label for="city-input">City</label>
                <input type="text" id="city-input" name="city_name" autocomplete="off"
                value="{{ old('city_name', optional($employee->city)->name) }}">
                <input type="hidden" id="city-id" name="city_id" value="{{ old('city_id', $employee->city_id ?? '') }}">
                </div>
                <div id="city-suggestions-container"></div>
            </li>

            <li>
                IBAN:
                <span x-show="!editing">{{$employee->iban}}</span>
                <input x-show="editing" type="text" name="iban" value="{{$employee->iban}}">
            </li>

            <li>
                Bank account name:
                <span x-show="!editing">{{$employee->name}}</span>
                <input x-show="editing" type="text" name="name" value="{{$employee->name}}">
            </li>
        </ul>

        <button x-show="editing" type="submit" class="btn-save">Save</button>
        </form>



<h3>Contacts</h3>
<button x-show="editing" type="button" onclick="toggleContactForm()" class="button button-contacts">+ Add contact</button>

<div id="contact-form" style="display: none; margin-top: 1rem;">
    <form action="{{ route('employees.contact_infos.store', $employee) }}" method="POST">
        @csrf

        <label for="type">Type:</label>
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
                    <svg x-show="editing" width="20" height="20" onclick="return confirm('Are you sure you want to delete the contact?')"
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
            <svg x-show="editing" width="20" height="20" class="svg-delete">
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
            <svg x-show="editing" width="20" height="20" class="svg-delete">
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
<a href="{{ route('vacations.accrual.create', $employee) }}" class="button" style="background-color: #000;">Add hours</a>

<p>Total: {{ $employee->vacation_days }} days ({{ $employee->vacation_hours }} hours)</p>
<button onclick="toggleVacationUsageForm()" class="button" style="background-color: #000;">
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






<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('city-input');
    const hiddenId = document.getElementById('city-id');
    const suggestionsContainer = document.getElementById('city-suggestions-container');

    const fetchCities = (query) => {
        if (query.length < 2) {
            suggestionsContainer.innerHTML = '';
            return;
        }

        fetch(`/cities/search?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(cities => {
                let html = '<ul>';
                cities.forEach(city => {
                    html += `<li data-id="${city.id}">${city.name}</li>`;
                });
                html += '</ul>';

                suggestionsContainer.innerHTML = html;

                suggestionsContainer.querySelectorAll('li').forEach(li => {
                    li.addEventListener('mousedown', (e) => { 
                        e.preventDefault(); 
                        input.value = li.textContent;
                        hiddenId.value = li.dataset.id;
                        suggestionsContainer.innerHTML = '';
                    });
                });
            });
    };


    input.addEventListener('input', () => {
        const query = input.value.trim();
        hiddenId.value = '';
        fetchCities(query);
    });


    input.addEventListener('blur', () => {
        const query = input.value.trim();

        if (query.length > 0 && hiddenId.value === '') {

            const formData = new FormData();
            formData.append('name', query);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('/cities/store', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(city => {

                hiddenId.value = city.id;
            });
        }
    });
});
</script>
</div>
@endsection
