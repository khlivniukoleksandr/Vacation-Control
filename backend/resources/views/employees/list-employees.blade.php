{{-- Сторінка зі списком всіх співробітників --}}

@extends('app')
@section('content')
    <div class="flex flex-col lg:flex-row">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>

        <div class="main-content custom-container flex-1">
            <div class="main-content-buttons flex flex-wrap items-center justify-between gap-4 mb-4">
                <div class="flex space-x-2">
                    <a href="{{ route('employees.index', ['filter' => 'all']) }}"
                        class="button button-filter {{ request('filter') === 'all' ? 'active' : '' }}">All</a>
                    <a href="{{ route('employees.index', ['filter' => 'current']) }}"
                        class="button button-filter {{ request('filter') === 'current' ? 'active' : '' }}">Current</a>
                </div>
                {{-- Форма пошуку --}}
                <form method="GET" action="{{ route('employees.index') }}"
                    class="relative w-full sm:w-1/2 md:w-1/3 lg:w-1/4">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search"
                        class="input-search h-full w-full">
                    <span class="absolute top-1/2 right-4 -translate-y-1/2 flex items-center w-6 h-6">
                        <svg width="24" height="24">
                            <use href="/img/icons.svg#icon-search"></use>
                        </svg>
                    </span>
                </form>

                <a href="{{ route('employees.create') }}" class="button button-add w-full sm:w-auto">+ Add</a>
            </div>

            <div class="employees-list-section overflow-x-auto">
                @if ($employees->isNotEmpty())
                    <ul class="employees-list min-w-max">
                        <li class="employees-list-card grid grid-cols-4 gap-4 p-4 font-bold border-b-2 border-gray-300">
                            <p class="column-name column-title">Name</p>
                            <p class="column-date column-title">Hiring date</p>
                            <p class="column-contract column-title">Contract end date</p>
                            <p class="column-vacation column-title">Vacation days available</p>
                        </li>
                        @foreach ($employees as $employee)
                            <li
                                class="employees-list-card grid grid-cols-4 gap-4 p-4 border-b border-gray-200 hover:bg-gray-50 transition-colors">
                                <a href="{{ route('employees.show', $employee->id) }}" class="column-name truncate">
                                    <p>{{ $employee->full_name }}</p>
                                </a>
                                <p class="column-date truncate">{{ $employee->hiring_date->format('d-m-Y') }}</p>
                                <p
                                    class="column-contract truncate
    @if ($employee->contract_end_date) @if ($employee->contract_end_date->isPast())
            text-orange-400
        @elseif($employee->contract_end_date->lessThanOrEqualTo(\Carbon\Carbon::now()->addMonth()))
            text-red-600 @endif
    @endif
">
                                    {{ $employee->isPermanentContract() }}
                                </p>
                                <p class="column-vacation truncate @if($employee->vacation_days <= 0) text-red-500 @endif ">
                                    {{ floor($employee->vacation_days) }} days</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <h2 class="text-center text-xl text-gray-500">No employees</h2>
                @endif
            </div>

            <div class="mt-8 flex items-center">
                <div class="mr-auto">
                    {{ $employees->links('vendor.pagination.default') }}
                </div>
                {{-- Можливість вибирати скільки працівників буде показано на сторінці --}}
                <div class="flex items-center gap-4">
                    <label for="per_page">Per page:</label>
                    <select id="per_page" onchange="window.location.href = this.value"
                        class="rounded-lg border-gray-300 shadow-sm focus:ring-opacity-50">
                        @foreach ([6, 10, 15, 25] as $perPage)
                            <option value="{{ url()->current() }}?per_page={{ $perPage }}"
                                @if (request('per_page') == $perPage) selected @endif>
                                {{ $perPage }}
                            </option>
                        @endforeach
                    </select>
                </div>
                {{--  --}}
            </div>
        </div>
    </div>
@endsection
