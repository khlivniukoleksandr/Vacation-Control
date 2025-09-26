@extends('app')

@section('content')
    <div class="flex flex-col lg:flex-row">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>
        <div class="main-content flex-1 p-4">
            <div class="flex flex-col lg:flex-row gap-8">
                {{-- Запити на відпустку" --}}
                <div class="w-full lg:w-1/2 rounded-lg p-6">
                    <h2 class="text-2xl font-bold mb-4 text-gray-800">Current requests</h2>
                    <div class="overflow-x-auto vacations-table">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr class="table-header">
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-xs tracking-wider md:px-6 md:text-sm lg:text-base">Name</th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-xs tracking-wider md:px-6 md:text-sm lg:text-base">Vacation period</th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-xs tracking-wider md:px-6 md:text-sm lg:text-base">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($requestedLeaves as $leave)
                                    <tr class="table-item">
                                        <td class="px-4 py-4 whitespace-nowrap font-medium text-xs md:px-6 text-xs md:text-sm lg:text-base">
                                            <a href="{{ route('employees.show', $leave->employee->id) }}"
                                                class="hover:text-blue-800 hover:underline text-xs md:text-sm lg:text-base">
                                                {{ $leave->employee->first_name }} {{ $leave->employee->last_name }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-xs md:px-6 md:text-sm lg:text-base">
                                            {{ $leave->start_date->format('d.m.Y') }} –
                                            {{ $leave->end_date->format('d.m.Y') }}
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-xs {{ $leave->status === 'declined' ? 'text-red-600' : 'text-yellow-500' }} md:px-6 md:text-sm lg:text-base">
                                            {{ ucfirst($leave->status) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-4 py-4 text-center text-xs md:px-6 md:text-sm lg:text-base">
                                            There are currently no vacation requests.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-[20px] px-4 md:px-6">
                        {{ $requestedLeaves->links('vendor.pagination.default') }}
                    </div>
                </div>

                {{-- Дні народження --}}
                <div class="w-full lg:w-1/2 rounded-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Upcoming birthdays</h2>
                    <div class="overflow-x-auto birthdays-table">
                        <table class="min-w-full divide-y">
                            <thead class="bg-gray-50">
                                <tr class="table-header">
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-xs tracking-wider md:px-6 md:text-sm lg:text-base">Name</th>
                                    <th scope="col" class="px-4 py-3 text-left font-semibold text-xs tracking-wider md:px-6 md:text-sm lg:text-base">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y">
                                @forelse($upcomingBirthdays as $birthday)
                                    <tr class="table-item-birthdays">
                                        <td class="px-4 py-4 whitespace-nowrap font-medium md:px-6 text-xs md:text-sm lg:text-base">
                                            <a href="{{ route('employees.show', $leave->employee->id) }}"
                                                class="hover:text-blue-800 hover:underline text-xs md:text-sm lg:text-base">
                                            {{ $birthday->employee->first_name }} {{ $birthday->employee->last_name }}
                                            </a>
                                        </td>
                                        <td class="px-4 py-4 whitespace-nowrap text-left text-xs md:px-6 md:text-sm lg:text-base">
                                            {{ $birthday->next_birthday->format('d.m.Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-4 py-4 text-center text-gray-500 text-xs md:px-6 md:text-sm lg:text-base">
                                            No birthdays are planned for the near future.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-[20px] px-4 md:px-6">
                        {{ $upcomingBirthdays->links('vendor.pagination.default') }}
                    </div>
                </div>
            </div>

            {{-- Закінчечння контрактів --}}
            <div class="flex flex-col">
                <div class=" w-full lg:w-1/2 rounded-lg p-6">
                    <h2 class="text-2xl font-bold mb-4 text-gray-800">Expiring Contracts</h2>
                    @if ($expiringContracts->isNotEmpty())
                        <div class="overflow-x-auto contracts-table">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr class="table-header">
                                        <th scope="col" class="px-4 py-3 text-left font-semibold text-xs tracking-wider md:px-6 md:text-sm lg:text-base">Name</th>
                                        <th scope="col" class="px-4 py-3 text-left font-semibold text-xs tracking-wider md:px-6 md:text-sm lg:text-base">End Date</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($expiringContracts as $employee)
                                        <tr class="table-item">
                                            <td class="px-4 py-4 whitespace-nowrap font-medium text-xs md:px-6 text-xs md:text-sm lg:text-base">
                                                <a href="{{ route('employees.show', $leave->employee->id) }}"
                                                class="hover:text-blue-800 hover:underline text-xs md:text-sm lg:text-base">
                                                    {{ $employee->first_name }} {{ $employee->last_name }}
                                                </a>
                                            </td>
                                            <td class="px-4 py-4 whitespace-nowrap text-xs md:px-6 md:text-sm lg:text-base text-red-600 font-medium">
                                                {{ \Carbon\Carbon::parse($employee->contract_end_date)->format('d.m.Y') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="p-4 rounded-lg bg-green-100 text-green-700">
                            <p class="text-center font-medium">No expiring contracts in the next 30 days.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection