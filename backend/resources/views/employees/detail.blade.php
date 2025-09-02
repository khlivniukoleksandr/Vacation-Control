@extends('app')

@section('content')
    <div class="all-content">

        <div class=sidebar>
            @include('includes.sidebar')
        </div>

        <div x-data="{ editing: false }" class="main-content-page">

            <div class="main-content-detail-buttons">
                <h2 class="detail-title">{{ $employee->full_name }}'s card</h2>

                <button @click = "editing = !editing" class="button button-edit">
                    <span x-show="!editing" class="button-edit-text">Edit</span>
                    <span x-show="editing" class="button-edit-text">Cancel</span>
                </button>
            </div>
            <div class="main-content-detail-info mt-3">
                <form method="POST" action="{{ route('employees.update', $employee) }}">
                    @csrf
                    @method('PUT')

                    <ul class="employee-detail-list">

                        <li class="employee-detail-list-item" x-show="editing">
                            <span class="employee-detail-list-item-title">User:</span>
                            <select name="user_id" class="rounded-lg">
                                <option value="" {{ is_null($employee->user_id) ? 'selected' : '' }}>
                                    Without user
                                </option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $employee->user_id === $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach

                            </select>
                        </li>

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
                            <span x-show="!editing">{{ $employee->date_of_birth->format('Y-m-d') }}</span>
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
                            <span x-show="!editing">{{ $employee->hiring_date->format('Y-m-d') }}</span>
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
                            <span x-show="!editing">{{ $employee->hours_per_week }} hours</span>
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
                    <div class="documents" x-data="{ showGeneralModal: false, showMonthlyModal: false, showAddModal: false, docType: '' }">
                        <div class="flex flex-col gap-3">
                            <ul class="documents-list">
                                <li class="documents-list-item-tittle underline-title">
                                    <button @click="showGeneralModal = true"
                                        style="font-weight: 600;padding-left: 10px;display: flex;gap: 10px;">Documents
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
                            <a href="#" class="ml-auto button button-edit"
                                @click.prevent="docType = 'general'; showAddModal = true">
                                + Add
                            </a>
                        </div>
                        <div class="flex flex-col gap-3">
                            <ul class="documents-list">
                                <li class="documents-list-item-tittle underline-title">
                                    <button @click="showMonthlyModal = true"
                                        style="font-weight: 600;padding-left: 10px;display: flex;gap: 10px;">Monthly
                                        Documents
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

                            <a href="#" class="ml-auto button button-edit"
                                @click.prevent="docType = 'monthly'; showAddModal = true">
                                + Add
                            </a>
                        </div>

                        <div x-show="showAddModal" x-transition
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            @include('documents.create')
                        </div>

                    </div>


                    <div class="vacations" style="margin-top:50px;" x-data="{ showVacationModal: false }">


                        <div class="space-y-6">

                            {{-- Vacation Summary --}}
                            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                                <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                                    <span>Vacation Days Left</span>
                                    <span
                                        class="{{ $employee->vacation_hours <= 0 ? 'text-red-800 font-semibold' : 'text-gray-500' }}">
                                        {{ $employee->vacation_days }} days ({{ $employee->vacation_hours }} hours)
                                    </span>
                                </div>
                            </div>

                            {{-- Vacation History --}}
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                                <div x-data="{ showVacationModal: false }" x-init="@if (session('showVacationModal')) showVacationModal = true @endif"
                                    class="bg-white rounded-lg shadow-sm border border-gray-200">

                                    <div
                                        class="flex items-center px-4 py-3 border-b bg-gray-50 text-sm font-semibold text-gray-700">
                                        <span>Vacation History</span>
                                        <button @click="showVacationModal = true"
                                            class="ml-auto px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs rounded-md">
                                            + Add vacation
                                        </button>
                                    </div>

                                    {{-- Підключення модалки на додавання відпустки --}}
                                    <div id="vacation-usage-form">
                                        @include('employees.vacations-usage-modal')
                                    </div>
                                </div>


                                <table class="min-w-full divide-y divide-gray-200 text-sm">
                                    <thead class="bg-gray-100 text-left font-semibold text-gray-700">
                                        <tr>
                                            <th class="px-4 py-2">Vacation period</th>
                                            <th class="px-4 py-2">Status</th>
                                            <th class="px-4 py-2 text-center">Days</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 text-gray-800">
                                        @foreach ($vacationUsages as $usage)
                                            <tr x-data="{ show: false }" @mouseenter="show = true"
                                                @mouseleave="show = false" class="hover:bg-gray-50 transition relative">

                                                <td class="px-4 py-2 whitespace-nowrap">
                                                    {{ $usage->start_date->format('d.m.Y') }} –
                                                    {{ $usage->end_date->format('d.m.Y') }}

                                                    {{-- Вікно з коментарем при ховері --}}
                                                    <div x-show="show" x-transition
                                                        class="absolute top-full w-64 p-2 bg-white text-black text-xs rounded shadow-lg z-10">
                                                        {{ $usage->comment }}
                                                    </div>
                                                </td>
                                                {{-- Зміна статусу --}}
                                                <td class="px-2 py-2">

                                                    <form
                                                        action="{{ route('vacation.updateStatus', ['employee' => $employee->id, 'usage' => $usage->id]) }}"
                                                        method="POST">
                                                        @csrf
                                                        <select name="status" onchange="this.form.submit()"
                                                            class="pl-2 pr-6 py-1 text-xs rounded-full font-medium
                @if ($usage->status === 'confirmed') bg-green-100 text-green-900
                @elseif($usage->status === 'declined') bg-red-100 text-red-900
                @else bg-yellow-100 text-yellow-900 @endif
                border-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                            <option value="requested"
                                                                {{ $usage->status === 'requested' ? 'selected' : '' }}>
                                                                Requested</option>
                                                            <option value="confirmed"
                                                                {{ $usage->status === 'confirmed' ? 'selected' : '' }}>
                                                                Approved</option>
                                                            <option value="declined"
                                                                {{ $usage->status === 'declined' ? 'selected' : '' }}>
                                                                Declined</option>
                                                        </select>
                                                    </form>

                                                <td class="px-4 py-2 text-center">
                                                    {{ round($usage->hours_used / 24) }}
                                                </td>



                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                                {{-- Пагінація --}}
                                <div class="p-4">
                                    {{ $vacationUsages->links() }}
                                </div>
                            </div>

                            {{-- Vacation Used --}}
                            <div class="bg-white rounded-lg shadow-sm p-4 ">
                                <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                                    <span>Vacation Days Used</span>
                                    <span class="text-gray-500">{{ $employee->usedVacationDays() }}</span>
                                </div>
                            </div>

                        </div>




                    </div>
                </div>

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
