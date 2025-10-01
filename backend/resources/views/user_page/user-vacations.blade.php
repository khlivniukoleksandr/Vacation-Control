@extends('app')

{{-- Сторінка для користувача - відпустки --}}
@section('content')
    <div class="flex">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>

        <div class="main-content-page custom-container">
            <h2 class="detail-title mb-4 lg:text-center">Vacation Schedule</h2>

            <div class="vacations" x-data="{ showVacationModal: false }">

                <div id="vacation-usage-form">
                    @include('employees.vacations-usage-modal')
                </div>

                <div class="space-y-6 lg:w-1/2 lg:m-auto">

                    <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">

                        <div class="flex items-center justify-between text-sm font-medium text-gray-700">
                            <span>Vacation Days Left</span>
                            <span class="{{ $employee->vacation_hours <= 0 ? 'text-red-800 font-semibold' : 'text-gray-500' }}">
                                {{ $employee->vacation_days }} days
                            </span>
                        </div>
                    </div>

                    <button @click="showVacationModal = true"
                                class="sm:ml-auto w-full bg-white shadow-xl rounded-lg h-8 font-bold text-base text-[#3369cd] hover:text-blue-800
                                lg:bg-[#3369cd] lg:text-white">
                                + Add vacation
                            </button>
                    
                        
                        <div class="flex flex-col sm:flex-row items-start sm:items-center px-4 py-3 border-b bg-gray-50 text-sm font-semibold text-gray-700 gap-2 sm:gap-0">
                            <span>Vacation History</span>
                            
                        </div>

                        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-100 text-left font-semibold text-gray-700">
                                <tr>
                                    <th class="px-4 py-2 whitespace-nowrap font-semibold text-sm md:text-base">Vacation period</th>
                                    <th class="px-4 py-2 whitespace-nowrap font-semibold text-sm md:text-base">Status</th>
                                    <th class="px-4 py-2 text-center whitespace-nowrap font-semibold text-sm md:text-base">Days</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-800">
                                @foreach ($vacationUsages as $usage)
                                    
                                    <tr x-data="{ show: false }" @mouseenter="show = true"
                                        @mouseleave="show = false" class="hover:bg-gray-50 transition relative">
                                        
                                        <td class="px-4 py-2 whitespace-nowrap text-sm md:text-base">
                                            {{ $usage->start_date->format('d.m.Y') }} –
                                            {{ $usage->end_date->format('d.m.Y') }}
                                            <div x-show="show" x-transition
                                                class="absolute top-full w-64 p-2 bg-white text-black text-xs rounded shadow-lg z-10">
                                                {{ $usage->comment }}
                                            </div>
                                        </td>
                                        <td class="px-2 py-2 whitespace-nowrap">
                                            {{--  Status --}}
                                            <span class="rounded-full pl-2 pr-2 py-1 text-xs md:text-base @if ($usage->status === 'confirmed') bg-green-100 text-green-900 @elseif($usage->status === 'declined') bg-red-100 text-red-900 @else bg-yellow-100 text-yellow-900 @endif">
                                                {{ $usage->status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-2 text-center whitespace-nowrap text-sm md:text-base">
                                            {{ round($usage->hours_used / 24) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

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
                </div>
            </div>
        </div>
    </div>
@endsection