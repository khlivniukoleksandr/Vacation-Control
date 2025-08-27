@extends('app')

@section('content')
    <div class="all-content">

        <div class=sidebar>
            @include('includes.sidebar')
        </div>

        <div x-data="{ editing: false }" class="main-content-page">
            {{-- <a href="{{route('employees.index')}}" class="link"><- Back to list</a> --}}
            <div class="main-content-detail-buttons">
                <h2 class="detail-title">{{ $employee->full_name }}'s card</h2>

                <button @click = "editing = !editing" class="button button-edit">
                    <span x-show="!editing" class="button-edit-text">Edit</span>
                    <span x-show="editing" class="button-edit-text">Cancel</span>
                </button>
            </div>
            <div class="main-content-detail-info">
                <form method="POST" action="{{ route('employees.update', $employee) }}">
                    @csrf
                    @method('PUT')

                    <ul class="employee-detail-list">
                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">First name:</span>
                            <span x-show="!editing">{{ $employee->first_name }}</span>
                            <input x-show="editing" type="text" name="first_name" class="rounded-lg"
                                value="{{ $employee->first_name }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Last name:</span>
                            <span x-show="!editing">{{ $employee->last_name }}</span>
                            <input x-show="editing" type="text" name="last_name" class="rounded-lg"
                                value="{{ $employee->last_name }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Date of birth:</span>
                            <span x-show="!editing">{{ $employee->date_of_birth }}</span>
                            <input x-show="editing" type="date" name="date_of_birth" class="rounded-lg"
                                value="{{ \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d') }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Place of birth:</span>
                            <span x-show="!editing">{{ $employee->place_of_birth }}</span>
                            <input x-show="editing" type="text" name="place_of_birth" class="rounded-lg"
                                value="{{ $employee->place_of_birth }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Gender:</span>
                            <span x-show="!editing">{{ $employee->sex }}</span>
                            <select x-show="editing" name="sex" class="rounded-lg">
                                <option value="M">M</option>
                                <option value="F">F</option>
                            </select>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Hiring date:</span>
                            <span x-show="!editing">{{ $employee->hiring_date }}</span>
                            <input x-show="editing" type="date" name="hiring_date" class="rounded-lg"
                                value="{{ \Carbon\Carbon::parse($employee->hiring_date)->format('Y-m-d') }}">
                        </li>

                        <li class="employee-detail-list-item flex">
                            <span class="employee-detail-list-item-title">Contract end date:</span>
                            <span x-show="!editing">{{ $employee->isPermanentContract() }}</span>

                            <div x-data="{ isPermanent: {{ old('is_permanent', $employee->is_permanent) ? 'true' : 'false' }} }" class="flex flex-col">
                                <label x-show="editing">Permanent contract
                                    <input type="hidden" name="is_permanent" value="0" class="rounded">
                                    <input type="checkbox" name="is_permanent" value="1" class="rounded"
                                        x-model="isPermanent"
                                        {{ old('is_permanent', $employee->is_permanent) ? 'checked' : '' }}>
                                </label>
                                <input x-show="editing" type="date" name="contract_end_date" class="rounded-lg"
                                    :disabled="isPermanent"
                                    :class="isPermanent
                                        ?
                                        'bg-gray-100 text-gray-500 cursor-not-allowed' :
                                        'bg-white text-black border-gray-400'"
                                    value="{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('Y-m-d') }}">
                            </div>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Hours per week:</span>
                            <span x-show="!editing">{{ $employee->hours_per_week }}</span>
                            <input x-show="editing" type="number" name="hours_per_week" class="rounded-lg"
                                value="{{ $employee->hours_per_week }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Passport №:</span>
                            <span x-show="!editing">{{ $employee->passport_number }}</span>
                            <input x-show="editing" type="text" name="passport_number" class="rounded-lg"
                                value="{{ $employee->passport_number }}" style="max-width: 130px;">
                        </li>
                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Expiration date:</span>
                            <span x-show="!editing">{{ $employee->passport_expiration_date->format('Y-m-d') }}</span>
                            <input x-show="editing" type="date" name="passport_expiration_date" class="rounded-lg"
                                value="{{ optional($employee->passport_expiration_date)->format('Y-m-d') }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">BSN:</span>
                            <span x-show="!editing">{{ $employee->bsn }}</span>
                            <input x-show="editing" type="text" name="bsn" class="rounded-lg"
                                value="{{ $employee->bsn }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Address:</span>
                            <span x-show="!editing">{{ $employee->street }}</span>
                            <input x-show="editing" type="text" name="street" class="rounded-lg"
                                value="{{ $employee->street }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Postcode:</span>
                            <span x-show="!editing">{{ $employee->postcode }}</span>
                            <input x-show="editing" type="text" name="postcode" class="rounded-lg"
                                value="{{ $employee->postcode }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">City:</span>
                            <span x-show="!editing">{{ $employee->city->name }}</span>

                            <input x-show="editing" type="text" name="city_name" autocomplete="off"
                                class="rounded-lg" value="{{ old('city_name', optional($employee->city)->name) }}">
                            <input x-show="editing" type="hidden" id="city-id" name="city_id" class="rounded-lg"
                                value="{{ old('city_id', $employee->city_id ?? '') }}">

                            <div id="city-suggestions-container"></div>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">IBAN:</span>
                            <span x-show="!editing">{{ $employee->iban }}</span>
                            <input x-show="editing" type="text" name="iban" class="rounded-lg"
                                value="{{ $employee->iban }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Account holder:</span>
                            <span x-show="!editing">{{ $employee->name }}</span>
                            <input x-show="editing" type="text" name="name" class="rounded-lg"
                                value="{{ $employee->name }}">
                        </li>
                    </ul>
                    <button x-show="editing" type="submit" class="button button-success">Save</button>
                </form>


                <div class="contacts">
                    <div class="contacts-button-wrapper" style="display: flex;align-items: center;gap: 10px;">
                        <h3 style="font-weight: 600;">Contacts</h3>
                        <button x-show="editing" type="button" onclick="toggleContactForm()"
                            class="button button-edit">+ Add</button>
                    </div>
                    <div id="contact-form" style="display: none; margin-top: 1rem;">
                        <form action="{{ route('employees.contact_infos.store', $employee) }}" method="POST">
                            @csrf
                            <select name="type" required>
                                <option value="telephone">Tel</option>
                                <option value="messenger">Messenger</option>
                                <option value="email">Email</option>
                            </select>

                            <input type="text" name="contact" maxlength="100" required placeholder="Contact">

                            <button type="submit" class="button">Add</button>
                        </form>
                    </div>
                    <ul class="contacts-list">
                        @foreach ($employee->contactInfos as $info)
                            <li class="contacts-list-item">
                                {{ ucfirst($info->type) }}: {{ $info->contact }}

                                <form
                                    action="{{ route('employees.contact_infos.destroy', ['employee' => $employee->id, 'contact_info' => $info->id]) }}"
                                    method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">
                                        <svg x-show="editing" width="20" height="20"
                                            onclick="return confirm('Are you sure you want to delete the contact?')"
                                            class="svg-delete">
                                            <use href="/img/icons.svg#icon-bin"></use>
                                        </svg>
                                    </button>
                                </form>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Documents --}}
                <div class="employee-section">
                    <div class="documents" x-data="{ showGeneralModal: false, showMonthlyModal: false }">

                        <ul class="documents-list">
                            <li class="documents-list-item-tittle underline-title">
                                <button @click="showGeneralModal = true"
                                    style="font-weight: 600;padding-left: 10px;display: flex;gap: 10px;">Documents
                                    <a href={{ route('employees.documents.create', $employee->id) }} x-show="editing">
                                        <svg width="20" height="20" style="fill: #3369cd;">
                                            <use href="/img/icons.svg#icon-folder"></use>
                                        </svg>
                                    </a>
                                </button>

                                {{-- Підключення модального вікна --}}
                                @include('documents.modal-general-documents')

                            </li>
                            @forelse ($generalDocuments->take(4) as $doc)
                                <li class="documents-list-item">
                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                        class="link mr-auto">
                                        {{ $doc->file_name }}
                                    </a>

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

                        <ul class="documents-list">
                            <li class="documents-list-item-tittle underline-title">
                                <button @click="showMonthlyModal = true"
                                    style="font-weight: 600;padding-left: 10px;display: flex;gap: 10px;">Monthly Documents
                                    <a href={{ route('employees.documents.create', $employee->id) }} x-show="editing">
                                        <svg width="20" height="20" style="fill: #3369cd;">
                                            <use href="/img/icons.svg#icon-folder"></use>
                                        </svg>
                                    </a>
                                </button>

                                {{-- Підключення модального вікна --}}
                                @include('documents.modal-monthly-documents')

                            </li>
                            @forelse ($monthlyDocuments->sortByDesc('added_at')->take(4) as $doc)
                                <li class="documents-list-item">
                                    <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                        class="link mr-auto">
                                        {{ $doc->file_name }}
                                    </a>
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
                    </div>


                    <div class="vacations">

                        <div id="vacation-usage-form" style="display: none;">
                            <form method="POST" action="{{ route('vacations.usage.store', $employee) }}">
                                @csrf
                                @include('employees.vacations-usage')
                            </form>
                        </div>

                        <button onclick="toggleVacationUsageForm()" class="button" style="background-color: #000;">
                            Add vacation
                        </button>

                        <ul class="vacation-list">

                            <li class="vacation-list-item">
                                <span>VACATION DAYS LEFT:</span>
                                <span class="dots"></span>
                                <p>{{ $employee->vacation_days }} days ({{ $employee->vacation_hours }} hours)</p>
                            </li>
                            @foreach ($employee->vacationUsages as $usage)
                                <li class="vacation-list-item vacation-usages">
                                    <p>{{ $usage->start_date->format('d.m.Y') }} – {{ $usage->end_date->format('d.m.Y') }}
                                    </p>
                                    <p>Confirmed: {{ $usage->confirmed ? 'Yes' : 'No' }}</p>
                                    <span class="dots"></span>
                                    <p>{{ round($usage->hours_used / 24) }}</p>
                                </li>
                            @endforeach
                            <li class="vacation-list-item">
                                <span class="vacation-title">VACATION DAYS USED</span>
                                <span class="dots"></span>
                                <p>{{ $employee->usedVacationDays() }}</p>
                            </li>
                        </ul>
                        <form x-show="editing" id="delete-form" action="{{ route('employees.destroy', $employee) }}"
                            method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                onclick="return confirm('Are you sure you want to delete the employee?')"
                                class="btn-delete">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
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
    </div>
@endsection
