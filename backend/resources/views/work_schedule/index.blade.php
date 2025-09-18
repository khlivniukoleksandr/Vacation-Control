@extends('app')

@section('content')
    <div class="flex">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>
        <div class="main-content">
            <div id="calendar-container" class="">
                {{-- Хедер календаря --}}
                <div class="calendar-header flex items-center justify-center sm:justify-start gap-4 mb-8">
                    <button id="prevWeekBtn"
                        class="p-2 text-gray-700 hover:bg-gray-200 rounded-full transition-colors duration-200">
                        <svg height="25" width="25">
                            <use href="/img/icons.svg#icon-arrow-left"></use>
                        </svg>
                    </button>
                        @php
                            $isThisWeek = Carbon\Carbon::parse($currentDate)->isSameWeek(Carbon\Carbon::now());
    
                            if ($isThisWeek) {
                            $buttonClasses = 'button button-filter active';
                            } else {
                            $buttonClasses = 'button button-filter';
                            }
                        @endphp

                        <button id="todayBtn"
                        class=" {{ $buttonClasses }}">
                        Today
                        </button>
                    <button id="nextWeekBtn"
                        class="p-2 text-gray-700 hover:bg-gray-200 rounded-full transition-colors duration-200">
                        <svg height="25" width="25">
                            <use href="/img/icons.svg#icon-arrow-right"></use>
                        </svg>
                    </button>
                    {{-- Відображення на якому тижні зараз користувач --}}
                    <h2 id="calendarTitle" class="text-2xl font-semibold text-gray-800 ml-4"></h2>
                    {{--  --}}
                    <button id="publishBtn" class="ml-auto button
                        @if ($hasUnpublishedSchedules)
                        button
                        @else
                        bg-gray-400 text-gray-200 cursor-not-allowed
                        @endif"
                        @if (!$hasUnpublishedSchedules)
                        disabled
                        @endif>
                        Publish
                        </button>
                </div>
                {{-- --}}
                <div class="calendar-grid bg-white border-gray-300 rounded-lg shadow-xl overflow-x-auto">
                    {{-- Заголовки календаря --}}
                    <div
                        class="calendar-row grid grid-cols-[150px_repeat(7,_minmax(150px,_1fr))] divide-x divide-gray-300 bg-gray-100 font-semibold text-center text-gray-700">
                        <div class="p-4 flex items-center justify-center square">Name</div>
                        @foreach ($dates as $date)
                        {{-- Стилі для вихідних днів(хедер таблиці) --}}
                            @php
                                $isWeekend = $date->format('N') >= 6;
                                $headerClasses = $isWeekend ? 'bg-[rgba(95,221,79,0.11)]' : '';
                            @endphp
                            <div class="p-4 flex items-center justify-center {{ $headerClasses }}">
                                <span class="block">{{ $date->format('D') }}.</span>
                                <span>{{ $date->format('d') }}</span>
                            </div>
                        @endforeach
                    </div>
                    {{-- Рядки з даними про співробітників --}}

                    @foreach ($calendarData as $employeeData)
                        <div
                            class="calendar-row grid grid-cols-[150px_repeat(7,_minmax(150px,_1fr))] divide-x divide-gray-300 border-gray-300">
                            <div class="pt-3 pl-3 pr-3 flex items-center font-medium text-gray-900 overflow-hidden truncate"
                                style="white-space: wrap;">
                                {{ $employeeData['full_name'] }}
                            </div>
                            @foreach ($employeeData['daily_events'] as $dayData)
                            {{-- Стилі для вихідних днів (клітинки) --}}
                                @php
                                    $isWeekend = (new Carbon\Carbon($dayData['date']))->format('N') >= 6;
                                    $cellClasses = $isWeekend ? 'bg-[rgba(95,221,79,0.11)]' : '';
                                    $vacationStatus = '';
                                    if (isset($dayData['vacations']) && count($dayData['vacations']) > 0) {
                                        $vacationStatus = $dayData['vacations'][0]['status'];
                                    }

                                    if ($vacationStatus === 'confirmed') {
                                        $cellClasses = 'bg-green-200 flex-1'; // Фон для підтвердженої відпустки
                                    } elseif ($vacationStatus === 'requested') {
                                        $cellClasses = 'bg-[rgba(255,224,137,0.5)]'; // Фон клітинки для requested відпустки
                                    }
                                @endphp
                                <div
                                    class="p-2 min-h-[60px] border-gray-300 {{ $cellClasses }} transition-colors duration-200 flex justify-center flex-col items-center gap-2 relative">

                                    @if ($vacationStatus === 'confirmed')
                                        <div class="w-full text-center text-green-800 font-medium p-2">
                                            Vacation (confirmed)
                                        </div>
                                    @else
                                        {{-- Якщо відпустка requested або її немає, показуємо інпути --}}
                                        @if ($vacationStatus === 'requested')
                                            <div class="">Request</div>
                                        @endif
                                        <div class="flex items-center">
                                            <input type="time" class="work-time-input w-1/2 rounded text-center"
                                                data-employee-id="{{ $employeeData['id'] }}" data-date="{{ $dayData['date'] }}"
                                                data-time-type="start"
                                                value="{{ optional(collect($dayData['schedules'])->first())['start_time'] ?? '' }}">
                                            <span>-</span>
                                            <input type="time" class="work-time-input w-1/2 rounded text-center"
                                                data-employee-id="{{ $employeeData['id'] }}" data-date="{{ $dayData['date'] }}"
                                                data-time-type="end"
                                                value="{{ optional(collect($dayData['schedules'])->first())['end_time'] ?? '' }}">
                                        </div>
                                        {{-- Кількість годин --}}
                                        @if ($dayData['total_hours'] > 0)
                                            <div class="total-hours-display">
                                                {{ number_format($dayData['total_hours'], 1) }}h
                                            </div>
                                        @endif
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection


<script>
    document.addEventListener('DOMContentLoaded', function() {
        const prevBtn = document.getElementById('prevWeekBtn');
        const nextBtn = document.getElementById('nextWeekBtn');
        const todayBtn = document.getElementById('todayBtn');
        const calendarTitle = document.getElementById('calendarTitle');
        const currentDate = new Date('{{ $currentDate }}');
        const publishBtn = document.getElementById('publishBtn');

        // Функція для оновлення стану кнопки Publish
        function updatePublishButton(hasUnpublished) {
            if (hasUnpublished) {
                publishBtn.classList.remove('bg-gray-400', 'text-gray-200', 'cursor-not-allowed');
                publishBtn.classList.add('button-publish');
                publishBtn.disabled = false;
            } else {
                publishBtn.classList.remove('button-publish');
                publishBtn.classList.add('bg-gray-400', 'text-gray-200', 'cursor-not-allowed');
                publishBtn.disabled = true;
            }
        }

        // Запит при натисканіі кнопки Publish
        if (publishBtn) {
            publishBtn.addEventListener('click', function() {
                const currentDateStr = '{{ $currentDate }}';
                
                fetch('/admin/calendar/publish', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        date: currentDateStr
                    })
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => { throw new Error(text) });
                    }
                    return response.json();
                })
                .then(data => {
                    alert('The schedule has been successfully published!');
                    updatePublishButton(false);
                })
                .catch(error => console.error('Error with publishing schedules:', error));
            });
        }
        
        // Оновлення заголовка календаря при переході на іншу сторінку
        const updateTitle = (date) => {
            const startOfWeek = new Date(date);
            const endOfWeek = new Date(date);
            endOfWeek.setDate(endOfWeek.getDate() + 6);
            const startStr = startOfWeek.toLocaleDateString('en', {
                day: 'numeric',
                month: 'long'
            });
            const endStr = endOfWeek.toLocaleDateString('en', {
                day: 'numeric',
                month: 'long'
            });
            const year = startOfWeek.getFullYear();
            calendarTitle.textContent = `${startStr} - ${endStr}, ${year}`;
        };
        updateTitle(currentDate);

        // Обробники для кнопок навігації
        todayBtn.addEventListener('click', () => {
            window.location.href = window.location.pathname;
        });

        prevBtn.addEventListener('click', () => {
            const newDate = new Date(currentDate);
            newDate.setDate(newDate.getDate() - 7);
            window.location.href = `?date=${newDate.toISOString().split('T')[0]}`;
        });

        nextBtn.addEventListener('click', () => {
            const newDate = new Date(currentDate);
            newDate.setDate(newDate.getDate() + 7);
            window.location.href = `?date=${newDate.toISOString().split('T')[0]}`;
        });

        // Автоматичний розрахунок годин та збереження
        const workTimeInputs = document.querySelectorAll('.work-time-input');

        workTimeInputs.forEach(input => {
            input.addEventListener('change', function() {
                const employeeId = this.dataset.employeeId;
                const date = this.dataset.date;
                const timeType = this.dataset.timeType;
                const value = this.value;

                const otherInput = document.querySelector(
                    `[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="${timeType === 'start' ? 'end' : 'start'}"]`
                );
                const otherValue = otherInput.value;

                if (value && otherValue) {
                    const data = {
                    employee_id: employeeId,
                    date: date,
                    start_time: document.querySelector(`[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="start"]`).value,
                    end_time: document.querySelector(`[data-employee-id="${employeeId}"][data-date="${date}"][data-time-type="end"]`).value,
                };

                    fetch('/admin/calendar/save-schedule', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                        body: JSON.stringify(data)
                    })
                    .then(response => {
                        if (!response.ok) {
                            return response.text().then(text => {
                                throw new Error(text)
                            });
                        }
                        return response.json();
                    })
                    .then(data => {
                        const cell = input.closest('.flex-col');
                        let totalHoursElement = cell.querySelector('.total-hours-display');

                        if (!totalHoursElement) {
                            totalHoursElement = document.createElement('div');
                            totalHoursElement.classList.add('total-hours-display');
                            cell.appendChild(totalHoursElement);
                        }

                        if (data.schedule) {
                            const startTime = new Date(`2000-01-01T${data.schedule.start_time}`);
                            const endTime = new Date(`2000-01-01T${data.schedule.end_time}`);

                            let diffInHours = (endTime - startTime) / (1000 * 60 * 60);
                            if (diffInHours < 0) {
                                diffInHours += 24;
                            }
                            
                            totalHoursElement.textContent = `${diffInHours.toFixed(1)}h`;

                            // Оновлення стану кнопки Publish
                            if (publishBtn) {
                                updatePublishButton(true);
                            }
                        } else {
                            totalHoursElement.textContent = '';
                        }
                    })
                    .catch(error => console.error('Error with saving data:', error));
                }
            });
        });
    });
</script>
