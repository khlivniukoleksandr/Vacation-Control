@extends('app')

@section('content')
    <div class="flex flex-col sm:flex-row">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>
        <div class="main-content flex-1">
            <div id="calendar-container" class="w-full">
                {{-- Хедер календаря --}}
                <div class="calendar-header flex flex-col sm:flex-row items-end justify-between gap-4 mb-4 sm:mb-8">
                    <div class="flex items-center gap-2 sm:gap-4">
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

                        <button id="todayBtn" class="{{ $buttonClasses }} px-3 py-1 text-sm sm:px-4 sm:py-2 sm:text-base">
                            Today
                        </button>
                        <button id="nextWeekBtn"
                                class="p-2 text-gray-700 hover:bg-gray-200 rounded-full transition-colors duration-200">
                            <svg height="25" width="25">
                                <use href="/img/icons.svg#icon-arrow-right"></use>
                            </svg>
                        </button>
                        {{-- Відображення на якому тижні зараз користувач --}}
                        <h2 id="calendarTitle" class="font-semibold text-gray-800 ml-0 sm:ml-4 text-center sm:text-left lg:text-xl"></h2>
                    </div>
                    {{-- --}}
                    @if (Auth::user()->role == 'admin')
                        <div class="flex items-center gap-2 sm:gap-5 mt-4 sm:mt-0 justify-end">
                            <button id="copyScheduleBtn" class="button button-edit px-3 py-1 text-sm sm:px-4 sm:py-2 sm:text-base">Copy</button>
                            <button id="pasteScheduleBtn" class="button button-edit px-3 py-1 text-sm sm:px-4 sm:py-2 sm:text-base">Paste</button>
                            <span id="draftLabel" class="font-bold text-sm sm:text-base @if (!$hasUnpublishedSchedules) hidden @endif">
                                Draft
                            </span>

                            <button id="publishBtn" class="button px-3 py-1 text-sm sm:px-4 sm:py-2 sm:text-base
                                @if ($hasUnpublishedSchedules)
                                button-publish
                                @else
                                bg-gray-400 text-gray-200 cursor-not-allowed
                                @endif"
                                @if (!$hasUnpublishedSchedules)
                                disabled
                                @endif>
                                @if ($hasUnpublishedSchedules)
                                Publish
                                @else
                                Published
                                @endif
                            </button>
                        </div>
                    @endif
                </div>

                {{-- Горизонт. скролл--}}
                <div class="calendar-grid w-full relative bg-white border border-gray-300 rounded-lg shadow-xl overflow-x-auto">
                    {{-- Заголовки календаря --}}
                    <div class="calendar-row w-full min-w-max grid grid-cols-[minmax(100px,180px)_repeat(7,minmax(70px,1fr))_minmax(70px,0.5fr)] divide-x divide-gray-300 bg-gray-100 font-semibold text-center text-gray-700">
                        <div class="p-2 sm:p-4 flex items-center justify-center font-semibold text-sm">Name</div>
                        @foreach ($dates as $date)
                            {{-- Стилі для вихідних днів(хедер таблиці) --}}
                            @php
                                $isWeekend = $date->format('N') >= 6;
                                $headerClasses = $isWeekend ? 'bg-[rgba(95,221,79,0.11)] text-green-700' : '';
                                $textClasses = $isWeekend ? 'text-green-700' : '';
                            @endphp
                            <div class="p-2 flex flex-col items-center justify-center text-sm {{ $headerClasses }}">
                                <span class="block font-semibold {{ $textClasses }}">{{ $date->format('D') }}.</span>
                                <span class="font-semibold {{ $textClasses }}">{{ $date->format('d') }}</span>
                            </div>
                        @endforeach
                        {{-- Колонка для загальних годин --}}
                        <div class="p-2 sm:p-4 flex items-center justify-center font-semibold text-sm">Weekly time</div>
                    </div>

                    {{-- Рядки з даними про співробітників --}}
                    @foreach ($calendarData as $employeeData)
                        <div class="calendar-row group w-full min-w-max grid grid-cols-[minmax(100px,180px)_repeat(7,minmax(70px,1fr))_minmax(70px,0.5fr)] divide-x divide-gray-300 border-b border-gray-300 odd:bg-gray-100" data-employee-id="{{ $employeeData['id'] }}">
                            <div class="p-2 sm:p-3 flex items-center font-medium text-gray-900 whitespace-normal break-words text-base min-h-12 bg-inherit">
                                {{ $employeeData['full_name'] }}
                            </div>
                            @php
                                $totalWeeklyHours = 0;
                            @endphp
                            @foreach ($employeeData['daily_events'] as $dayData)
                                @php
                                    $isWeekend = (new Carbon\Carbon($dayData['date']))->format('N') >= 6;
                                    $vacationStatus = '';
                                    if (isset($dayData['vacations']) && count($dayData['vacations']) > 0) {
                                        $vacationStatus = $dayData['vacations'][0]['status'];
                                    }
                                @endphp
                                <div
                                    class="p-1 sm:p-2 min-h-[60px] border-gray-300 transition-colors duration-200 flex justify-center flex-col items-center gap-1 relative text-xs sm:text-base
                                    @if ($vacationStatus === 'confirmed')
                                        bg-red-500
                                    @elseif ($vacationStatus === 'requested')
                                        bg-[rgba(255,224,137,0.5)]
                                    @elseif ($isWeekend)
                                        bg-[rgba(95,221,79,0.11)]
                                    @else
                                        bg-white group-odd:bg-gray-100
                                    @endif
                                    ">
                                    {{-- Вміст клітинки --}}
                                    @if ($vacationStatus === 'confirmed')
                                        <div class="w-full length font-medium text-center text-xs lg:text-base sm:text-base p-1">
                                            <p class="text-xs lg:text-base">Vacation</p>
                                            <p class="text-xs lg:text-base">0h</p>
                                        </div>
                                    @else
                                        {{-- Якщо відпустка requested або її немає, відображені інпути --}}
                                        @if ($vacationStatus === 'requested')
                                            <div class="text-[0.7rem] sm:text-xs lg:text-base">Request</div>
                                        @endif
                                        @if (Auth::user()->role == 'admin')
                                        <div class="flex items-center justify-center schedule-input-wrapper gap-0.5">
                                            <input type="text" class="work-time-input w-8 sm:w-10 rounded text-center text-xs lg:text-base"
                                                   data-employee-id="{{ $employeeData['id'] }}" data-date="{{ $dayData['date'] }}"
                                                   data-time-type="start"
                                                   value="{{ optional(collect($dayData['schedules'])->first())['start_time'] ?? '' }}"
                                                   inputmode="numeric"
                                                   onblur="autoFormatTime(this)"
                                                   placeholder="__">
                                            <span class="text-xs mx-1 sm:text-sm lg:text-base">-</span>
                                            <input type="text" class="work-time-input w-8 sm:w-10 rounded text-center text-xs lg:text-base"
                                                   data-employee-id="{{ $employeeData['id'] }}" data-date="{{ $dayData['date'] }}"
                                                   data-time-type="end"
                                                   value="{{ optional(collect($dayData['schedules'])->first())['end_time'] ?? '' }}"
                                                   inputmode="numeric"
                                                   onblur="autoFormatTime(this)"
                                                   placeholder="__">
                                        </div>
                                        @else
                                            @php
                                                $schedule = optional(collect($dayData['schedules'])->first());
                                            @endphp

                                            <span class="sm:text-sm lg:text-base">{{ $schedule['start_time'] ?? '' }} - {{ $schedule['end_time'] ?? '' }}</span>

                                        @endif
                                        {{-- Кількість годин --}}
                                        @if (isset($dayData['total_hours']))
                                            <div class="total-hours-display text-xs lg:text-base">
                                                {{ number_format($dayData['total_hours'], 1) }}h
                                            </div>
                                            @php
                                                $totalWeeklyHours += $dayData['total_hours'];
                                            @endphp
                                        @else
                                            <div class="total-hours-display"></div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                            {{-- Клітинки з загальними годинами --}}
                            <div class="p-2 sm:p-3 flex items-center justify-center text-xs sm:text-sm font-semibold total-weekly-hours bg-inherit">
                                {{ number_format($totalWeeklyHours, 1) }}h
                            </div>
                        </div>
                    @endforeach
                </div>
                {{-- Час за тиждень всіхх саівробітників --}}
                <div class="p-4 flex items-center justify-end gap-2 sm:gap-5 mt-2 text-sm sm:text-base">
                    @php
                        $totalWeeklyHoursAllEmployees = 0;
                        foreach ($calendarData as $employeeData) {
                            foreach ($employeeData['daily_events'] as $dayData) {
                                if (isset($dayData['total_hours'])) {
                                    $totalWeeklyHoursAllEmployees += $dayData['total_hours'];
                                }
                            }
                        }
                    @endphp
                    <span><strong>Total weekly time:</strong></span>
                    <span id="totalWeeklyHoursAll" class="text-base sm:text-lg"> <strong>{{ number_format($totalWeeklyHoursAllEmployees, 1) }}h</strong></span>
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