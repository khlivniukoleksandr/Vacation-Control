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

                {{-- Підключення основної інформації та форми редагування --}}
                @include('employees.employee-detail-info')


                {{-- Контакти --}}
                <div class="contacts">
                    <div class="contacts-button-wrapper" style="display: flex;align-items: center;gap: 10px;">
                        <p class="mb-3"><strong>Contacts</strong></p>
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

                            <button type="submit" class="button button-edit mt-3">Add</button>
                        </form>
                    </div>
                    <ul class="contacts-list">
                        @foreach ($employee->contactInfos as $info)
                            <li class="contacts-list-item mb-[10px]">
                                <strong>{{ ucfirst($info->type) }}:</strong> {{ $info->contact }}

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

                {{-- Документи --}}
                <div class="employee-section">
                    <div class="documents" x-data="{ showGeneralModal: false, showMonthlyModal: false, showAddModal: false, docType: '' }">
                        <div class="flex flex-col gap-3">
                            <ul class="documents-list">
                                <li class="documents-list-item-tittle flex items-center">
                                    <button @click="showGeneralModal = true"
                                        class="font-semibold pl-4 flex gap-3">Documents
                                    </button>

                                    {{-- Підключення модального вікна на додавання документа--}}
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
                                    <li class="documents-list-item">No general documents.</li>
                                @endforelse
                            </ul>
                            <a href="#" class="ml-auto button button-edit"
                                @click.prevent="docType = 'general'; showAddModal = true">
                                + Add
                            </a>
                        </div>
                        <div class="flex flex-col gap-3">
                            <ul class="documents-list">
                                <li class="documents-list-item-tittle flex items-center">
                                    <button @click="showMonthlyModal = true"
                                        class="font-semibold pl-4 flex gap-3">Monthly
                                        Documents
                                    </button>

                                    {{-- Підключення модального вікна на додавання документа --}}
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
                                    <li class="documents-list-item">No monthly documents.</li>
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

{{-- Відпустки --}}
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
                                            class="ml-auto font-bold text-base text-[#3369cd] hover:text-blue-800">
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

            </div>
        </div>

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

        <script>
            function toggleContactForm() {
    const form = document.getElementById("contact-form");
    form.style.display = form.style.display === "none" ? "block" : "none";
}

        </script>
    @endsection
