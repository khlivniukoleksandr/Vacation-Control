@extends('app')

@section('content')
    <div class="flex">
        <div class=sidebar>
            @include('includes.sidebar')
        </div>
        <div class="main-content">
            <div class="flex flex-col md:flex-row gap-8 min-h-screen">

                <div class="w-full md:w-1/2 rounded-lg p-6">
                    <h2 class="text-2xl font-bold mb-4 text-gray-800">Current requests</h2>

                    <div class="overflow-x-auto vacations-table">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr class="table-header">
                                    <th scope="col" class="px-6 py-3 text-left  font-semibold  tracking-wider">Name</th>
                                    <th scope="col" class="px-6 py-3 text-left  font-semibold  tracking-wider">Vacation
                                        period</th>
                                    <th scope="col" class="px-6 py-3 text-left  font-semibold tracking-wider">Status</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($requestedLeaves as $leave)
                                    <tr class="table-item">
                                        <td class="px-6 py-4 whitespace-nowrap font-medium">
                                            <a href="{{ route('employees.show', $leave->employee->id) }}"
                                                class="hover:text-blue-800 hover:underline">
                                                {{ $leave->employee->first_name }} {{ $leave->employee->last_name }}
                                            </a>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap ">
                                            {{ $leave->start_date->format('d.m.Y') }} –
                                            {{ $leave->end_date->format('d.m.Y') }}
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-sm {{ $leave->status === 'declined' ? 'text-red-600' : 'text-yellow-500' }}">
                                            {{ ucfirst($leave->status) }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-6 py-4 text-center">
                                            There are currently no vacation requests.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        
                    </div>
                    <div class="mt-[20px]">
                        {{ $requestedLeaves->links('vendor.pagination.default') }}
                        </div>
                </div>

                <div class="w-full md:w-1/2 rounded-lg p-6">
                    <h2 class="text-2xl font-bold mb-4">Upcoming birthdays</h2>

                    <div class="overflow-x-auto birthdays-table">
                        <table class="min-w-full divide-y">
                            <thead class="bg-gray-50">
                                <tr class="table-header">
                                    <th scope="col" class="px-6 py-3 text-left font-semibold tracking-wider">Name</th>
                                    <th scope="col" class="px-6 py-3 text-left font-semibold tracking-wider">Date</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y">
                                @forelse($upcomingBirthdays as $birthday)
                                    <tr class="table-item-birthdays">
                                        <td class="px-6 py-4 whitespace-nowrap  font-medium">
                                            {{ $birthday->employee->first_name }} {{ $birthday->employee->last_name }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-left">
                                            {{ $birthday->next_birthday->format('d.m.Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="px-6 py-4 text-center text-gray-500">
                                            No birthdays are planned for the near future.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection
