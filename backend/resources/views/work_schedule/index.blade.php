@extends('app')

@section('content')
    <div class="flex flex-col lg:flex-row">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>
        <div class="main-content-page flex-1">
            <div id="calendar-container" class="w-full @if (!$user->isAdmin()) lg:w-1/2 mx-auto @endif">
                @if (!$user->isAdmin())
                    <h3 class="detail-title mb-4 lg:text-center">Working schedule</h3>
                @endif
                <div class="calendar-header flex flex-col lg:flex-row items-end justify-between gap-4 mb-4 lg:mb-8">
                    <div class="flex items-center gap-2 lg:gap-4">
                        <button id="prevWeekBtn"
                            class="p-2 text-gray-700 hover:bg-gray-200 rounded-full transition-colors duration-200">
                            <svg height="25" width="25">
                                <use href="/img/icons.svg#icon-arrow-left"></use>
                            </svg>
                        </button>
                        @php
                            $isThisWeek = Carbon\Carbon::parse($currentDate)->isSameWeek(Carbon\Carbon::now());
                            $buttonClasses = $isThisWeek ? 'button button-filter active' : 'button button-filter';
                        @endphp

                        <button id="todayBtn"
                            class="{{ $buttonClasses }} px-3 py-1 text-sm 
                            @if (Auth::user()->role == 'admin') lg:px-4 lg:py-2 lg:text-base @endif
                            ">
                            Today
                        </button>
                        <button id="nextWeekBtn"
                            class="p-2 text-gray-700 hover:bg-gray-200 rounded-full transition-colors duration-200">
                            <svg height="25" width="25">
                                <use href="/img/icons.svg#icon-arrow-right"></use>
                            </svg>
                        </button>
                        <h2 id="calendarTitle"
                            class="font-semibold text-gray-800 ml-0
                            @if (Auth::user()->role == 'admin') lg:ml-4 lg:text-left @endif 
                            text-center text-base 
                            @if (Auth::user()->role == 'admin') lg:text-xl @endif">
                        </h2>
                    </div>
                    @if (Auth::user()->role == 'admin')
                        <div class="flex items-center gap-2 lg:gap-5 mt-4 lg:mt-0 justify-end">
                            <button id="copyScheduleBtn"
                                class="button button-edit px-3 py-1 text-sm lg:px-4 lg:py-2 lg:text-base">Copy</button>
                            <button id="pasteScheduleBtn"
                                class="button button-edit px-3 py-1 text-sm lg:px-4 lg:py-2 lg:text-base">Paste</button>

                            <div class="flex items-center gap-2 lg:gap-5 mt-4 lg:mt-0 justify-end">
                                <span id="draftLabel"
                                    class="font-bold text-sm lg:text-base text-red-600 
                                    @if (!$hasUnpublishedSchedules) hidden @endif">
                                    Draft Changes!
                                </span>

                                <div id="publish-status" class="flex items-center gap-2">
                                    <label for="publishToggle"
                                        class="font-semibold text-gray-700 text-sm lg:text-base">Published:</label>

                                    <label class="switch">
                                        <input type="checkbox" id="publishToggle" data-date="{{ $currentDate }}"
                                            @if ($isWeekPublished) checked @endif>
                                        <span class="slider round"></span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                @if (!$user->isAdmin() && !$isWeekPublished)
                    <div class="p-3 mb-4 rounded-lg bg-yellow-100 text-yellow-800 font-medium text-center shadow-md">
                        No published schedule for this week.
                    </div>
                @endif

                <div
                    class="calendar-grid w-full relative bg-white border border-gray-300 rounded-lg shadow-xl overflow-x-auto">

                    {{-- Хедер табл. --}}
                    <div
                        class="calendar-row items-center w-full items-start h-[40px] 
                        @if (Auth::user()->role == 'admin') min-w-max grid grid-cols-[minmax(100px,180px)_repeat(7,minmax(50px,1fr))_minmax(50px,0.3fr)] divide-x divide-gray-300 font-semibold text-center text-gray-700 bg-[#b5cfff]
                        @else
                            hidden @endif
                        ">
                        <div class="flex font-semibold text-sm lg:text-base pl-3">Name</div>
                        @foreach ($dates as $date)
                            @php
                                $isWeekend = $date->format('N') >= 6;
                                $headerClasses = $isWeekend ? ' text-green-700' : '';
                                $textClasses = $isWeekend ? 'text-green-700' : '';
                            @endphp
                            <div class="flex items-center text-sm {{ $headerClasses }}">
                                <span class="block font-semibold {{ $textClasses }}">{{ $date->format('D') }}.</span>
                                <span class="font-semibold {{ $textClasses }}">{{ $date->format('d') }}</span>
                            </div>
                        @endforeach

                        <div class="flex justify-center font-semibold text-sm">Time</div>
                    </div>


                    {{-- Дані працівників --}}
                    @foreach ($calendarData as $employeeData)
                        @if (Auth::user()->isAdmin() || $employeeData['id'] == $user->employee->id)
                            <div class="calendar-row group w-full border- border-gray-300 odd:bg-gray-100 @if ($user->isAdmin()) custom-h-40 @endif"
                                data-employee-id="{{ $employeeData['id'] }}">

                                <div
                                    class="
                                @if (Auth::user()->role == 'admin') min-w-max grid grid-cols-[minmax(100px,180px)_repeat(7,minmax(50px,1fr))_minmax(50px,0.3fr)] divide-x divide-gray-300
                                @else
                                    grid grid-cols-1 @endif
                                ">

                                    {{-- Ім'я --}}
                                    <div
                                        class="flex font-medium text-gray-900 whitespace-normal break-words text-sm lg:text-base min-h-12 bg-inherit pl-3
                                    @if (Auth::user()->role != 'admin') border-b items-center font-semibold text-xl lg:text-xl @else lg:border-b-0 @endif">
                                        {{ $employeeData['full_name'] }}
                                    </div>

                                    @php
                                        $totalWeeklyHours = 0;
                                    @endphp

                                    @foreach ($employeeData['daily_events'] as $dayData)
                                        @if ($user->isAdmin() || $isWeekPublished)
                                            @php
                                                $date = new Carbon\Carbon($dayData['date']);
                                                $isWeekend = $date->format('N') >= 6;
                                                $vacationStatus = $dayData['vacations'][0]['status'] ?? null;
                                                $hasVacation = $vacationStatus !== null;
                                                $isMessageVisible = isset($dayData['message']);

                                                $hoursForTotal = 0;
                                                if (
                                                    $vacationStatus !== 'confirmed' &&
                                                    ($isWeekPublished || Auth::user()->role == 'admin')
                                                ) {
                                                    $hoursForTotal = $dayData['total_hours'] ?? 0;
                                                }

                                                $bgColorClass = 'bg-white group-odd:bg-gray-100';

                                                if ($vacationStatus === 'confirmed') {
                                                    $bgColorClass = 'bg-red-500 text-white';
                                                } elseif ($vacationStatus === 'requested') {
                                                    $bgColorClass = 'bg-[rgba(255,224,137,0.5)]';
                                                } elseif ($isMessageVisible && !$hasVacation) {
                                                    $bgColorClass = 'bg-gray-100';
                                                } elseif ($isWeekend) {
                                                    $bgColorClass = 'bg-[rgba(95,221,79,0.11)]';
                                                }

                                                $displayClasses = '';
                                                if (Auth::user()->role == 'admin') {
                                                    $displayClasses =
                                                        'flex flex-col items-center justify-center border-r';
                                                } else {
                                                    $displayClasses =
                                                        'flex flex-row justify-between items-center px-4 py-3 border-t border-r-0 !min-h-[auto]';
                                                }
                                            @endphp

                                            <div class=" border-gray-300 transition-colors duration-200 relative text-xs lg:text-base custom-h-40 min-w-[70px] 
                                            {{ $bgColorClass }} 
                                            {{ $displayClasses }}
                                            
                                            
                                            
                                            data-date="{{ $dayData['date'] }}"
                                                data-employee-id="{{ $employeeData['id'] }}">

                                                @if (Auth::user()->role != 'admin')
                                                    <div class="text-left font-semibold text-gray-800 w-1/3 text-sm">
                                                        {{ $date->format('D') }}. {{ $date->format('d/m') }}
                                                    </div>
                                                @endif


                                                <div
                                                    class="flex items-center gap-1 
                                                @if (Auth::user()->role != 'admin') flex-row justify-end gap-4 w-2/3 @else justify-center @endif">


                                                    @if ($vacationStatus === 'confirmed')
                                                        <div
                                                            class="w-full flex gap-2 length font-medium text-center text-xs lg:text-base p-1 
                                                        @if (Auth::user()->role != 'admin') text-white @endif">
                                                            <p class="text-xs lg:text-sm text-white">Vacation</p>
                                                            <p class="text-xs lg:text-sm text-white">0h</p>
                                                        </div>
                                                    @elseif ($vacationStatus === 'requested')
                                                        <div class="text-[0.7rem] lg:text-base">Request</div>
                                                    @endif

                                                    @if (($isWeekPublished || Auth::user()->role == 'admin') && !$hasVacation)
                                                        @if (Auth::user()->role == 'admin')
                                                            <div
                                                                class="flex items-center justify-center schedule-input-wrapper">
                                                                <input type="text"
                                                                    class="work-time-input w-8 lg:w-12 rounded text-center text-xs lg:text-base"
                                                                    data-employee-id="{{ $employeeData['id'] }}"
                                                                    data-date="{{ $dayData['date'] }}"
                                                                    data-time-type="start"
                                                                    value="{{ optional(collect($dayData['schedules'])->first())['start_time'] ?? '' }}"
                                                                    inputmode="numeric" onblur="autoFormatTime(this)"
                                                                    placeholder="__">
                                                                <span class="text-xs">-</span>
                                                                <input type="text"
                                                                    class="work-time-input w-8 lg:w-12 rounded text-center text-xs lg:text-base"
                                                                    data-employee-id="{{ $employeeData['id'] }}"
                                                                    data-date="{{ $dayData['date'] }}" data-time-type="end"
                                                                    value="{{ optional(collect($dayData['schedules'])->first())['end_time'] ?? '' }}"
                                                                    inputmode="numeric" onblur="autoFormatTime(this)"
                                                                    placeholder="__">
                                                            </div>
                                                        @else
                                                            @php
                                                                $schedule = optional(
                                                                    collect($dayData['schedules'])->first(),
                                                                );
                                                                $timeDisplay =
                                                                    ($schedule['start_time'] ?? '') .
                                                                    ' - ' .
                                                                    ($schedule['end_time'] ?? '');
                                                            @endphp
                                                            <span class="lg:text-base font-medium text-gray-800">
                                                                {{ $timeDisplay === ' - ' ? '' : $timeDisplay }}
                                                            </span>
                                                        @endif

                                                        @if (isset($dayData['total_hours']) && $dayData['total_hours'] > 0)
                                                            <div
                                                                class="total-hours-display font-semibold text-sm text-blue-800">
                                                                {{ number_format($dayData['total_hours'], 1) }}h
                                                            </div>
                                                        @elseif (Auth::user()->role != 'admin' && $isWeekPublished)
                                                            <div class="total-hours-display"></div>
                                                        @endif
                                                    @endif

                                                    @php
                                                        $totalWeeklyHours += $hoursForTotal;
                                                    @endphp

                                                </div>
                                                {{-- Svg-іконка --}}
                                                @if (Auth::user()->role != 'admin')
                                                    <button class="toggle-colleagues ml-2">
                                                        <svg class="text-gray-600 transition-transform duration-200"
                                                            width="25px" height="25px">
                                                            <use href="/img/icons.svg#icon-bottom"></use>
                                                        </svg>
                                                    </button>
                                                @endif

                                            </div>
                                            {{-- Список колег які працюють в цей же день --}}
                                            @if (Auth::user()->role != 'admin')
                                                <div
                                                    class="colleagues-list hidden col-span-full bg-gray-50 border-t border-gray-300 px-4 py-2">
                                                    @php
                                                        $colleagues = collect($calendarData)
                                                            ->reject(fn($emp) => $emp['id'] === $employeeData['id'])
                                                            ->map(function ($emp) use ($dayData) {
                                                                $schedule = collect($emp['daily_events'])->firstWhere(
                                                                    'date',
                                                                    $dayData['date'],
                                                                );
                                                                if ($schedule && count($schedule['schedules'])) {
                                                                    return [
                                                                        'name' => $emp['full_name'],
                                                                        'time' =>
                                                                            ($schedule['schedules'][0]['start_time'] ??
                                                                                '') .
                                                                            ' - ' .
                                                                            ($schedule['schedules'][0]['end_time'] ??
                                                                                ''),
                                                                    ];
                                                                }
                                                                return null;
                                                            })
                                                            ->filter();
                                                    @endphp

                                                    @if ($colleagues->isNotEmpty())
                                                        <ul class="text-sm text-gray-700 space-y-1">
                                                            @foreach ($colleagues as $c)
                                                                <li
                                                                    class="flex justify-between border-b last:border-none pb-1 mr-8 ml-2">
                                                                    <span class="font-medium text-sm lg:text-base">{{ $c['name'] }}</span>
                                                                    <span class="text-gray-500">{{ $c['time'] }}</span>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <p class="text-sm text-gray-500">No colleagues this day</p>
                                                    @endif
                                                </div>
                                            @endif
                                        @endif
                                    @endforeach
                                    @if (Auth::user()->role == 'admin')
                                        <div
                                            class=" flex items-center justify-center text-xs lg:text-sm font-semibold total-weekly-hours bg-inherit
                                        @if (Auth::user()->role != 'admin') flex justify-end px-4 py-2 border-t border-gray-300 @else justify-center @endif
                                        ">
                                            @if (Auth::user()->role != 'admin')
                                                <span class="font-bold text-gray-800 mr-2">Total:</span>
                                            @endif
                                            {{ number_format($totalWeeklyHours, 1) }}h
                                        </div>
                                    @endif
                                </div>

                            </div>
                        @endif
                    @endforeach
                </div>

                <div class="p-4 flex items-center justify-end gap-2 lg:gap-5 mt-2 text-sm lg:text-base">
                    @php
                        $totalWeeklyHoursAllEmployees = 0;
                        // Розрахунок загальних годин, для адміна всі години, для користувача тільки його
                        if (Auth::user()->isAdmin()) {
                            foreach ($calendarData as $employeeData) {
                                foreach ($employeeData['daily_events'] as $dayData) {
                                    $vacationStatus = $dayData['vacations'][0]['status'] ?? null;
                                    if (isset($dayData['total_hours']) && $vacationStatus !== 'confirmed') {
                                        $totalWeeklyHoursAllEmployees += $dayData['total_hours'];
                                    }
                                }
                            }
                        } else {
                            foreach ($calendarData as $employeeData) {
                                if ($employeeData['id'] == $user->employee->id) {
                                    foreach ($employeeData['daily_events'] as $dayData) {
                                        $vacationStatus = $dayData['vacations'][0]['status'] ?? null;
                                        if (isset($dayData['total_hours']) && $vacationStatus !== 'confirmed') {
                                            $totalWeeklyHoursAllEmployees += $dayData['total_hours'];
                                        }
                                    }
                                    break;
                                }
                            }
                        }
                    @endphp
                    <span><strong>Total weekly time:</strong></span>
                    <span id="totalWeeklyHoursAll" class="text-base lg:text-lg">
                        <strong>{{ number_format($totalWeeklyHoursAllEmployees, 1) }}h</strong></span>
                </div>
            </div>
        </div>
    </div>
@endsection

<script>
    window.scheduleData = {
        currentDate: "{{ $currentDate }}",
        hasUnpublished: {{ $hasUnpublishedSchedules ? 'true' : 'false' }},
    };
</script>

<script src="/js/schedule-calendar.js" defer></script>

<script>
    function autoFormatTime(input) {
        let val = input.value.replace(/\D/g, '');

        if (val === '') {
            return;
        }

        if (val.length === 1 || val.length === 2) {
            if (parseInt(val) >= 0 && parseInt(val) <= 23) {
                val = val.padStart(2, '0') + ':00';
            }
        } else if (val.length >= 3) {
            val = val.slice(0, 2) + ':' + val.slice(2, 4);
        }

        input.value = val;
    }
</script>
