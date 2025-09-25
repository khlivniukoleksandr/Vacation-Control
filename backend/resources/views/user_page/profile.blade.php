@extends ('app')
@section('content')
    @if ($showModal)
        <div x-data="{ open: true }" x-show="open" x-transition
            class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-lg p-6 w-full max-w-md">
                <h2 class="text-xl font-semibold mb-4">Attention</h2>
                <p class="mb-4 text-gray-700">{{ $modalMessage }}</p>
                <button @click="open = false" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Close
                </button>
            </div>
        </div>
    @endif

    @if ($employee)
        <div class="flex">

            <div class=sidebar>
                @include('includes.sidebar')
            </div>

            <div class="main-content-page custom-container">

                <div class="main-content-detail-buttons">
                    <h2 class="detail-title">{{ $user->name }}</h2>

                </div>
                <div class="main-content-detail-info mt-3">
                    <ul class="employee-detail-list mr-auto">
                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">First name:</span>
                            <span>{{ $employee->first_name }}</span>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Last name:</span>
                            <span>{{ $employee->last_name }}</span>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Email:</span>
                            <span>{{ $user->email }}</span>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Hiring date:</span>
                            <span>{{ $employee->hiring_date->format('Y-m-d') }}</span>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Contract end date:</span>
                            <span x-show="!editing">{{ $employee->isPermanentContract() }}</span>
                        </li>

                        <li>
                            <span class="employee-detail-list-item-title">Hours per week:</span>
                            <span x-show="!editing">{{ $employee->hours_per_week }} hours</span>
                        </li>
                    </ul>


                    <div class="employee-section">
                        <div class="documents" x-data="{ showGeneralModal: false, showMonthlyModal: false }">
                            <div class="flex flex-col gap-3">
                                <ul class="documents-list">
                                    <li class="documents-list-item-tittle flex items-center justify-between pr-4">
                                        <p class="font-semibold pl-4 flex">General docs
                                        </p>
                                        <button @click="showGeneralModal = true"
                                            class="font-medium text-gray-500 hover:underline hover:text-gray-700">
                                            View all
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

                                        </li>
                                    @empty
                                        <li class="documents-list-item">No general documents.</li>
                                    @endforelse
                                </ul>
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

                                        {{-- Підключення модального вікна --}}
                                        @include('documents.modal-monthly-documents')

                                    </li>
                                    @forelse ($monthlyDocuments->sortByDesc('added_at')->take(4) as $doc)
                                        <li class="documents-list-item">
                                            <a href="{{ asset('storage/' . $doc->file_path) }}" target="_blank"
                                                class="link mr-auto">
                                                {{ $doc->file_name }}
                                            </a>
                                        </li>
                                    @empty
                                        <li class="documents-list-item">No monthly documents.</li>
                                    @endforelse
                                </ul>

                            </div>

                        </div>

                        <div class="vacations" style="margin-top:50px;" x-data="{ showVacationModal: false }">


                            {{-- Підключення модалки на додавання відпустки --}}

                            <div id="vacation-usage-form">

                                @include('employees.vacations-usage-modal')

                            </div>
                            <div class="space-y-6">

                                {{-- Vacation Summary --}}
                                <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
                                    <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                                        <span>Vacation Days Left</span>
                                        <span
                                            class="{{ $employee->vacation_hours <= 0 ? 'text-red-800 font-semibold' : 'text-gray-500' }}">
                                            {{ $employee->vacation_days }} days
                                        </span>
                                    </div>
                                </div>

                                {{-- Vacation History --}}
                                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-x-auto">
                                    <div
                                        class="flex flex-col sm:flex-row items-start sm:items-center px-4 py-3 border-b bg-gray-50 text-sm font-semibold text-gray-700 gap-2 sm:gap-0">
                                        <span>Vacation History</span>
                                        <button @click="showVacationModal = true"
                                            class="sm:ml-auto font-bold text-base text-[#3369cd] hover:text-blue-800">
                                            + Add vacation
                                        </button>
                                    </div>

                                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                                        <thead class="bg-gray-100 text-left font-semibold text-gray-700">
                                            <tr>
                                                <th class="px-4 py-2 whitespace-nowrap">Vacation period</th>
                                                <th class="px-4 py-2 whitespace-nowrap">Status</th>
                                                <th class="px-4 py-2 text-center whitespace-nowrap">Days</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 text-gray-800">
                                            @foreach ($vacationUsages as $usage)
                                                <tr x-data="{ show: false }" @mouseenter="show = true"
                                                    @mouseleave="show = false" class="hover:bg-gray-50 transition relative">
                                                    <td class="px-4 py-2 whitespace-nowrap">
                                                        {{ $usage->start_date->format('d.m.Y') }} –
                                                        {{ $usage->end_date->format('d.m.Y') }}
                                                        <div x-show="show" x-transition
                                                            class="absolute top-full w-64 p-2 bg-white text-black text-xs rounded shadow-lg z-10">
                                                            {{ $usage->comment }}
                                                        </div>
                                                    </td>
                                                    <td class="px-2 py-2 whitespace-nowrap">
                                                        <span
                                                            class="rounded-full pl-2 pr-2 py-1
                            @if ($usage->status === 'confirmed') bg-green-100 text-green-900
                            @elseif($usage->status === 'declined') bg-red-100 text-red-900
                            @else bg-yellow-100 text-yellow-900 @endif">
                                                            {{ $usage->status }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-2 text-center whitespace-nowrap">
                                                        {{ round($usage->hours_used / 24) }}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>

                                    <div class="p-4">
                                        {{ $vacationUsages->links('vendor.pagination.default') }}
                                    </div>
                                </div>
                                
                                {{-- Vacation Used --}}
                                <div class="bg-white rounded-lg shadow-sm p-4 ">
                                    <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                                        <span>Vacation Days Used</span>
                                        <span class="text-gray-500">{{ $user->employee->usedVacationDays() }}</span>
                                    </div>
                                </div>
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
                                                @if (abs(num: $record->vacation_hours) >= 4)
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
    @endif
@endsection
