@extends('app')
@section('content')
    <div class="flex">
        <div class=sidebar>
            @include('includes.sidebar')
        </div>

        <div class="main-content">
            <div class="main-content-buttons">
                <a href="{{ route('employees.index', ['filter' => 'all']) }}"
                    class="button button-filter {{ request('filter') === 'all' ? 'active' : '' }}">All</a>

                <a href="{{ route('employees.index', ['filter' => 'current']) }}"
                    class="button button-filter {{ request('filter') === 'current' ? 'active' : '' }}">Current</a>

                    {{-- Форма пошуку --}}
                <form method="GET" action="{{ route('employees.index') }}" class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search"
                        class="input-search h-full">
                    <span class="absolute top-[8px] right-4 flex items-center" style="width:30px;height:30px;">
                        <svg width="30" height="30">
                            <use href="/img/icons.svg#icon-search"></use>
                        </svg>
                    </span>
                </form>

                <a href="{{ route('employees.create') }}" class="button button-add">+ Add</a>
            </div>
            <div class="employees-list-section">
                @if ($employees->isNotEmpty())
                    <ul class="employees-list">
                        <li class="employees-list-card">
                            <p class="column-name column-title">Name</p>
                            <p class="column-date column-title">Hiring date</p>
                            <p class="column-contract column-title">Contract end date</p>
                            <p class="column-vacation column-title">Vacation days</p>
                        </li>
                        @foreach ($employees as $employee)
                            <li class="employees-list-card">
                                <a href="{{ route('employees.show', $employee->id) }}">
                                    <p class="column-name">{{ $employee->full_name }}</p>
                                </a>
                                <p class="column-date">{{ $employee->hiring_date->format('Y-m-d') }}</p>
                                <p class="column-contract">{{ $employee->isPermanentContract() }}</p>
                                <p class="column-vacation">{{ $employee->usedVacationDays() }} /
                                    {{ floor($employee->vacation_days) }} days</p>
                            </li>
                        @endforeach
                    </ul>
                @else
                    <h2>No employees</h2>
                @endif
            </div>
            <div class="mt-[50px]">
            {{ $employees->links('vendor.pagination.default') }}
            </div>

        </div>

    </div>
@endsection
