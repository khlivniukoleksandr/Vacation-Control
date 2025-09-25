@extends('app')

@section('content')
    <div class="flex">

        <div class=sidebar>
            @include('includes.sidebar')
        </div>

        <div x-data="{ editing: false }" x-cloak class="main-content-page">

            <div class="main-content-detail-buttons">
                <h2 class="detail-title">{{ $employee->full_name }}'s card</h2>

                <button @click = "editing = !editing" class="button button-edit">
                    <span x-show="!editing" class="button-edit-text">Edit</span>
                    <span x-show="editing" class="button-edit-text">Cancel</span>
                </button>
            </div>
            <div class="main-content-detail-info mt-3 custom-container">

                {{-- Підключення основної інформації та форми редагування --}}
                @include('employees.employee-detail-info')

                {{-- Контакти --}}
                <div class="contacts">
                    <div class="contacts-button-wrapper" style="display: flex;align-items: center;gap: 10px;">
                        <p class="mb-3"><strong>Contacts</strong></p>
                        <button x-show="editing" type="button" onclick="toggleContactForm()" class="button button-edit">+
                            Add</button>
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
                        <li><strong>Email:</strong> {{ $employee->user->email }}</li>
                        @foreach ($employee->contactInfos as $info)
                            <li class="contacts-list-item mb-[20px] mt-[15px]">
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
                                <li class="documents-list-item-tittle flex items-center justify-between pr-4">
                                    <p class="font-semibold pl-4">General docs
                                    </p>
                                    <button @click="showGeneralModal = true"
                                        class="font-medium text-gray-500 hover:underline hover:text-gray-700">
                                        View all
                                    </button>

                                    {{-- Підключення модального вікна на додавання документа --}}
                                    @include('documents.modal-general-documents')

                                </li>
                                @forelse ($generalDocuments->take(4) as $doc)
                                    <li class="documents-list-item">
                                        <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                            class="link mr-auto">
                                            {{ $doc->file_name }}
                                        </a>
                                        <span class="text-sm text-gray-500">
                                            .{{ $doc->getFileExtension() }}
                                        </span>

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
                            <a href="#" class="ml-0 lg:ml-auto button button-edit"
                                @click.prevent="docType = 'general'; showAddModal = true">
                                + Add
                            </a>
                        </div>
                        <div class="flex flex-col gap-3">
                            <ul class="documents-list">
                                <li class="documents-list-item-tittle flex items-center justify-between pr-4">
                                    <p class="font-semibold pl-4 flex">Monthly docs
                                    </p>
                                    <button @click="showMonthlyModal = true"
                                        class="font-medium text-gray-500 hover:underline hover:text-gray-700">
                                        View all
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
                                        <span class="text-sm text-gray-500">
                                            .{{ $doc->getFileExtension() }}
                                        </span>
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

                            <a href="#" class=" button button-edit ml-0 lg:ml-auto"
                                @click.prevent="docType = 'monthly'; showAddModal = true">
                                + Add
                            </a>
                        </div>

                        <div x-show="showAddModal" x-transition
                            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                            @include('documents.create')
                        </div>

                    </div>

                    {{-- Розділ Відпустки та Нарахування --}}
                    <div class="vacations" style="margin-top:50px;">

                        <div class="space-y-6">

                            {{-- Vacation Summary --}}
                            <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200" x-data="{
                                editing: false,
                                originalVacationDays: {{ $employee->vacation_days }},
                                vacationDays: {{ $employee->vacation_days }}
                            }">
                                <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                                    <span>Vacation Days Left</span>

                                    <template x-if="!editing">
                                        <button @click="editing = true"
                                            class="font-bold text-base text-[#3369cd] hover:text-blue-800 ml-4">
                                            Update
                                        </button>
                                    </template>

                                    <template x-if="editing">
                                        <div class="flex items-center gap-2">

                                            <button
                                                @click="saveVacationDays({{ $employee->id }}, originalVacationDays, vacationDays, '{{ csrf_token() }}'); editing = false"
                                                class="font-bold text-base text-green-600 hover:text-green-800 ml-4">
                                                Save
                                            </button>
                                            <button @click="editing = false; vacationDays = originalVacationDays"
                                                class="font-bold text-base text-gray-500 hover:text-gray-700">
                                                Cancel
                                            </button>
                                        </div>
                                    </template>

                                    <div class="flex-1 text-right ml-4">
                                        <span x-show="!editing"
                                            class="{{ $employee->vacation_hours <= 0 ? 'text-red-800 font-semibold' : 'text-gray-500' }}">
                                            <span x-text="vacationDays"
                                                class="{{ $employee->vacation_hours <= 0 ? 'text-red-800 font-semibold' : 'text-gray-500' }}"></span>
                                            days
                                        </span>

                                        <input x-show="editing" x-ref="vacationInput" x-model="vacationDays"
                                            type="number" min="0"
                                            class="w-20 text-right font-semibold border-gray-300 rounded-lg shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                                    </div>
                                </div>
                            </div>

                            {{-- ------------------------------------------------------ --}}
                            {{-- ТАБЛИЦЯ 1: Історія використаних відпусток (Vacation Usage) --}}
                            {{-- ------------------------------------------------------ --}}
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200" x-data="{ showVacationModal: false }"
                                x-init="@if (session('showVacationModal')) showVacationModal = true @endif">

                                <div
                                    class="flex items-center px-4 py-3 border-b bg-gray-50 text-sm font-semibold text-gray-700">
                                    <span>Vacation Usage History</span>
                                    <button @click="showVacationModal = true"
                                        class="ml-auto font-bold text-base text-[#3369cd] hover:text-blue-800">
                                        + Add vacation
                                    </button>
                                </div>

                                {{-- Підключення модалки на додавання відпустки --}}
                                <div id="vacation-usage-form">
                                    @include('employees.vacations-usage-modal')
                                </div>

                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                                        <thead class="bg-gray-100 text-left font-semibold text-gray-700">
                                            <tr>
                                                <th class="px-4 py-2">Vacation period</th>
                                                <th class="px-4 py-2">Status</th>
                                                <th class="px-4 py-2 text-center">Days used</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 text-gray-800">
                                            @forelse ($vacationUsages as $record)
                                                <tr>
                                                    <td class="px-4 py-2 whitespace-nowrap flex items-center gap-3">
                                                        {{ $record->start_date->format('d.m.Y') }} –
                                                        {{ $record->end_date->format('d.m.Y') }}
                                                        <div x-data="{ show: false }" @mouseenter="show = true"
                                                            @mouseleave="show = false"
                                                            class="hover:bg-gray-50 transition relative">
                                                            <svg width="18" height="18" fill="gray"
                                                                class="transition cursor-pointer svg-info">
                                                                <use href="/img/icons.svg#icon-info"></use>
                                                            </svg>
                                                            <div x-show="show" x-transition
                                                                class="absolute bottom-full w-64 p-2 bg-white text-black text-xs rounded shadow-lg z-10">
                                                                {{ $record->comment }}
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="px-2 py-2">
                                                        <form
                                                            action="{{ route('vacation.updateStatus', ['employee' => $employee->id, 'usage' => $record->id]) }}"
                                                            method="POST">
                                                            @csrf
                                                            <select name="status" onchange="this.form.submit()"
                                                                class="pl-2 pr-6 py-1 text-xs rounded-full font-medium @if ($record->status === 'confirmed') bg-green-100 text-green-900 @elseif($record->status === 'declined') bg-red-100 text-red-900 @else bg-yellow-100 text-yellow-900 @endif border-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                                <option value="requested"
                                                                    {{ $record->status === 'requested' ? 'selected' : '' }}>
                                                                    Requested</option>
                                                                <option value="confirmed"
                                                                    {{ $record->status === 'confirmed' ? 'selected' : '' }}>
                                                                    Approved</option>
                                                                <option value="declined"
                                                                    {{ $record->status === 'declined' ? 'selected' : '' }}>
                                                                    Declined</option>
                                                            </select>
                                                        </form>
                                                    </td>
                                                    <td class="px-4 py-2 text-center">
                                                        {{ round($record->hours_used / 24) }}
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="3" class="px-4 py-2 text-center text-gray-500">No
                                                        vacation usage recorded.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>

                                {{-- Пагінація --}}
                                <div class="p-4">
                                    {{ $vacationUsages->links('vendor.pagination.default') }}
                                </div>
                            </div>

                            {{-- Vacation Used --}}
                            <div class="bg-white rounded-lg shadow-sm p-4 ">
                                <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                                    <span>Vacation Days Used</span>
                                    <span class="text-gray-500">{{ $employee->usedVacationDays() }}</span>
                                </div>
                            </div>

                            {{-- Таблиця нарахувань/списань відпустки --}}
                            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                                <div
                                    class="flex items-center px-4 py-3 border-b bg-gray-50 text-sm font-semibold text-gray-700">
                                    <span>Accruals & Write-offs History</span>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                                        <thead class="bg-gray-100 text-left font-semibold text-gray-700">
                                            <tr>
                                                <th class="px-4 py-2">Date</th>
                                                <th class="px-4 py-2">Type</th>
                                                <th class="px-4 py-2">Comment</th>
                                                <th class="px-4 py-2 text-center">Days</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 text-gray-800">
                                            @forelse ($accrualsAndWriteOffs as $record)
                                                @if (abs($record->vacation_hours) >= 4)
                                                    <tr>
                                                        <td class="px-4 py-2 whitespace-nowrap">
                                                            {{ $record->added_at->format('d.m.Y') }}
                                                        </td>
                                                        <td class="px-4 py-2">
                                                            @if ($record->vacation_hours > 0)
                                                                <span
                                                                    class="inline-block px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                                    Accrual
                                                                </span>
                                                            @else
                                                                <span
                                                                    class="inline-block px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                                    Write-off
                                                                </span>
                                                            @endif
                                                        </td>
                                                        <td class="px-4 py-2 text-gray-600">
                                                            {{ $record->comment ?? 'N/A' }}
                                                        </td>
                                                        <td class="px-4 py-2 text-center font-bold">
                                                            @if ($record->vacation_hours > 0)
                                                                <span class="text-green-600">
                                                                    +{{ round($record->vacation_hours / 24, 2) }}
                                                                </span>
                                                            @else
                                                                <span class="text-red-600">
                                                                    {{ round($record->vacation_hours / 24, 2) }}
                                                                </span>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endif
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-4 py-2 text-center text-gray-500">No
                                                        accruals or write-offs recorded.</td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                    <div class="p-4">
                                        {{ $accrualsAndWriteOffs->links('vendor.pagination.default') }}
                                    </div>
                                </div>
                            </div>


                        </div>

                    </div>
                </div>

            </div>
        </div>

        <script src="/js/city-autocomplete.js"></script>

        <script src="/js/contact-form.js"></script>

        <script>
            function saveVacationDays(employeeId, originalVacationDays, newVacationDays, csrfToken) {
                const daysChange = newVacationDays - originalVacationDays;
                const hoursChange = daysChange * 24;

                if (daysChange === 0) {
                    alert('No changes to save.');
                    return;
                }

                try {
                    const url = `/admin/employees/${employeeId}/vacation-accrual`;
                    const formData = new FormData();

                    formData.append('_token', csrfToken);
                    formData.append('vacation_hours', hoursChange);
                    formData.append('comment', daysChange > 0 ? 'Manual Accrual' : 'Manual Write-off');

                    fetch(url, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'Accept': 'application/json',
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(errorData => {
                                    throw new Error(errorData.message || 'Network response was not ok.');
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {

                                window.location.reload();
                            } else {
                                alert('Error: ' + data.message);
                            }
                        })
                        .catch(error => {
                            console.error('Fetch error:', error);
                            alert('An error occurred while saving the data: ' + error.message);
                        });
                } catch (error) {
                    console.error('Caught error:', error);
                    alert('An unexpected error occurred.');
                }
            }
        </script>
    @endsection
