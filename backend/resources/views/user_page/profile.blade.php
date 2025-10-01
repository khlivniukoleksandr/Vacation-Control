{{-- Сторінка користувача --}}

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
                    <h2 class="detail-title">{{ $employee->getFullNameAttribute() }}</h2>

                </div>
                <div class="main-content-detail-info mt-3">
                    <ul class="employee-detail-list mr-20">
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


                    </div>
                </div>
    @endif
@endsection
