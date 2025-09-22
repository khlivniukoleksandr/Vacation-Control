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

                    <button id="todayBtn" class=" {{ $buttonClasses }}">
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
                    {{-- --}}
                    @if (Auth::user()->role == 'admin')
                    <div class="ml-auto flex items-center gap-5">
                                            <button id="copyScheduleBtn" class="button button-edit">Copy week</button>
                    <button id="pasteScheduleBtn" class="button button-edit">Paste week</button>
                            <span id="draftLabel" class="font-bold @if (!$hasUnpublishedSchedules) hidden @endif">
                                Draft
                            </span>

                            <button id="publishBtn" class="button
                                @if ($hasUnpublishedSchedules)
                                button button-publish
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
                {{-- --}}

                <div class="calendar-grid relative bg-white border-gray-300 rounded-lg shadow-xl overflow-x-auto">
                    {{-- Заголовки календаря --}}
                    <div
  class="calendar-row grid grid-cols-[minmax(100px,_220px)_repeat(7,_minmax(80px,_1fr))_minmax(60px,_0.5fr)] divide-x divide-gray-300 bg-gray-100 font-semibold text-center text-gray-700">

                        <div class="p-4 flex items-center justify-center square font-semibold">Name</div>
                        @foreach ($dates as $date)
                            {{-- Стилі для вихідних днів(хедер таблиці) --}}
                            @php
                                $isWeekend = $date->format('N') >= 6;
                                $headerClasses = $isWeekend ? 'bg-[rgba(95,221,79,0.11)] text-green-700' : '';
                                $textClasses = $isWeekend ? 'text-green-700' : '';
                            @endphp
                            <div class="p-4 flex items-center justify-center {{ $headerClasses }}">
                                <span class="block font-semibold {{ $textClasses }}">{{ $date->format('D') }}.</span>
                                <span class="font-semibold {{ $textClasses }}">{{ $date->format('d') }}</span>
                            </div>
                        @endforeach
                        {{-- Колонка для загальних годин --}}
                        <div class="p-4 flex items-center justify-center font-semibold">Weekly time</div>
                    </div>

                    {{-- Рядки з даними про співробітників --}}
                    @foreach ($calendarData as $employeeData)

                        <div class="calendar-row grid grid-cols-[minmax(100px,_220px)_repeat(7,_minmax(80px,_1fr))_minmax(60px,_0.5fr)] divide-x divide-gray-300 border-gray-300" data-employee-id="{{ $employeeData['id'] }}">
                            <div class="p-3 flex items-center font-medium text-gray-900 overflow-hidden truncate"
                                style="white-space: wrap;">
                                {{ $employeeData['full_name'] }}
                            </div>
                            @php
                                $totalWeeklyHours = 0; 
                            @endphp
                            @foreach ($employeeData['daily_events'] as $dayData)

                                @php
                                    $isWeekend = (new Carbon\Carbon($dayData['date']))->format('N') >= 6;
                                    $cellClasses = $isWeekend ? 'bg-[rgba(95,221,79,0.11)]' : '';
                                    $vacationStatus = '';
                                    if (isset($dayData['vacations']) && count($dayData['vacations']) > 0) {
                                        $vacationStatus = $dayData['vacations'][0]['status'];
                                    }

                                    if ($vacationStatus === 'confirmed') {
                                        $cellClasses = 'bg-red-500 flex-1'; 
                                    } elseif ($vacationStatus === 'requested') {
                                        $cellClasses = 'bg-[rgba(255,224,137,0.5)]';
                                    }
                                @endphp
                                <div
                                    class="p-2 min-h-[60px] border-gray-300 {{ $cellClasses }} transition-colors duration-200 flex justify-center flex-col items-center gap-2 relative">

                                    @if ($vacationStatus === 'confirmed')
                                        <div class="w-full text-center font-medium p-2">
                                            <p>Vacation (confirmed)</p>
                                            <p>0h</p>
                                        </div>
                                    @else
                                        {{-- Якщо відпустка requested або її немає, відображені інпути --}}
                                        @if ($vacationStatus === 'requested')
                                            <div class="">Request</div>
                                        @endif
                                        @if (Auth::user()->role == 'admin')
                                        <div class="flex items-center justify-center schedule-input-wrapper">
                                            <input type="text" class="work-time-input rounded text-center"
                                                data-employee-id="{{ $employeeData['id'] }}" data-date="{{ $dayData['date'] }}"
                                                data-time-type="start"
                                                value="{{ optional(collect($dayData['schedules'])->first())['start_time'] ?? '' }}"
                                                inputmode="numeric"
                                                onblur="autoFormatTime(this)"
                                                placeholder="__">
                                            <span>-</span>
                                            <input type="text" class="work-time-input rounded text-center"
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

                                        <span>{{ $schedule['start_time'] ?? '' }} - {{ $schedule['end_time'] ?? '' }}</span>

                                        @endif
                                        {{-- Кількість годин --}}
                                        @if (isset($dayData['total_hours']))
                                            <div class="total-hours-display">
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
                            <div class="p-3 flex items-center justify-center text-sm font-semibold total-weekly-hours">
                            {{ number_format($totalWeeklyHours, 1) }}h
                            </div>
                        </div>
                    @endforeach
            </div>
            <div class="p-4 flex items-center justify-end gap-5 mt-2">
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
            <span id="totalWeeklyHoursAll" class="text-lg"> <strong>{{ number_format($totalWeeklyHoursAllEmployees, 1) }}h</strong></span>
                </div>
        </div>

        
    </div>
@endsection




<script>
    document.addEventListener('DOMContentLoaded', function() {
        const copyScheduleBtn = document.getElementById('copyScheduleBtn');
        const pasteScheduleBtn = document.getElementById('pasteScheduleBtn');
        const calendarRows = document.querySelectorAll('.calendar-row:not(:first-child)');
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const currentDate = new Date('{{ $currentDate }}');
        const publishBtn = document.getElementById('publishBtn');
        const draftLabel = document.getElementById('draftLabel');


        function updateHoursDisplay(startInput, endInput) {
            if (!startInput || !endInput) return;

            const cell = startInput.closest('.flex-col');
            let totalHoursElement = cell.querySelector('.total-hours-display');
            
            if (!totalHoursElement) {
                totalHoursElement = document.createElement('div');
                totalHoursElement.classList.add('total-hours-display');
                cell.appendChild(totalHoursElement);
            }

            const startTimeValue = startInput.value;
            const endTimeValue = endInput.value;
            
            if (startTimeValue && endTimeValue) {
                const startTime = new Date(`2000-01-01T${startTimeValue}`);
                const endTime = new Date(`2000-01-01T${endTimeValue}`);
                let diffInHours = (endTime - startTime) / (1000 * 60 * 60);
                if (diffInHours < 0) {
                    diffInHours += 24;
                }
                totalHoursElement.textContent = `${diffInHours.toFixed(1)}h`;
            } else {
                totalHoursElement.textContent = '';
            }
        }

        function updateWeeklyTotal(employeeRow) {
            if (!employeeRow) return;
            
            let totalHours = 0;
            employeeRow.querySelectorAll('.total-hours-display').forEach(display => {
                const hoursText = display.textContent;
                if (hoursText) {
                    totalHours += parseFloat(hoursText.replace('h', ''));
                }
            });
            const totalCell = employeeRow.querySelector('.total-weekly-hours');
            if (totalCell) {
                totalCell.textContent = `${totalHours.toFixed(1)}h`;
            }
        }

        function updateTotalHoursAll() {
            calendarRows.forEach(row => {
                updateWeeklyTotal(row);
            });
            let totalWeeklyHoursAllEmployees = 0;
            document.querySelectorAll('.total-weekly-hours').forEach(cell => {
                const hoursText = cell.textContent;
                if (hoursText) {
                    totalWeeklyHoursAllEmployees += parseFloat(hoursText.replace('h', ''));
                }
            });
            const totalHoursAllElement = document.getElementById('totalWeeklyHoursAll');
            if(totalHoursAllElement) {
                totalHoursAllElement.innerHTML = `<strong>${totalWeeklyHoursAllEmployees.toFixed(1)}h</strong>`;
            }
        }

        function updatePublishButton(hasUnpublished) {
            if (hasUnpublished) {
                publishBtn.classList.remove('bg-gray-400', 'text-gray-200', 'cursor-not-allowed');
                publishBtn.classList.add('button-publish');
                publishBtn.disabled = false;
                publishBtn.textContent = 'Publish';
                if (draftLabel) {
                    draftLabel.style.display = 'block';
                }
            } else {
                publishBtn.classList.remove('button-publish');
                publishBtn.classList.add('bg-gray-400', 'text-gray-200', 'cursor-not-allowed');
                publishBtn.disabled = true;
                publishBtn.textContent = 'Published';
                if (draftLabel) {
                    draftLabel.style.display = 'none';
                }
            }
        }
        
// Логіка копіювання та вставлення
        copyScheduleBtn.addEventListener('click', () => {
            const schedulesToCopy = [];
            let hasSchedule = false;

            calendarRows.forEach(row => {

                const isVacationRow = row.querySelector('.vacation-confirmed') || row.querySelector('.bg-red-500');
                if (isVacationRow) {
                    return;
                }

                const employeeId = row.dataset.employeeId;
                if (!employeeId) return;

                const employeeSchedules = [];
                let rowHasSchedule = false;

                row.querySelectorAll('.flex-col').forEach(cell => {
                    const date = cell.querySelector('.work-time-input')?.dataset.date;
                    const startInput = cell.querySelector('[data-time-type="start"]');
                    const endInput = cell.querySelector('[data-time-type="end"]');

                    const startTime = startInput?.value;
                    const endTime = endInput?.value;

                    if (date) {
                        if (startTime || endTime) {
                            rowHasSchedule = true;
                        }
                        employeeSchedules.push({
                            date: date,
                            start_time: startTime || null,
                            end_time: endTime || null
                        });
                    }
                });
                
                if (rowHasSchedule) {
                    schedulesToCopy.push({
                        employee_id: employeeId,
                        schedules: employeeSchedules
                    });
                    hasSchedule = true;
                }
            });

            if (hasSchedule) {
                sessionStorage.setItem('copiedSchedules', JSON.stringify(schedulesToCopy));
                alert('Графік скопійовано! ✅');
            } else {
                alert('There is no schedule to copy this week.');
            }
        });

        // Логіка вставки тижневого графіка
        pasteScheduleBtn.addEventListener('click', async () => {
    const copiedSchedulesStr = sessionStorage.getItem('copiedSchedules');
    if (!copiedSchedulesStr) {
        alert('Немає скопійованого графіка для вставки.');
        return;
    }

    if (!confirm('Are you sure you want to insert a chart? This will overwrite the current data for this week.')) {
        return;
    }

    const copiedSchedules = JSON.parse(copiedSchedulesStr);
    const schedulesToSave = [];

    const currentWeekDates = [];
    const firstDay = new Date(currentDate);
    for (let i = 0; i < 7; i++) {
        const d = new Date(firstDay);
        d.setDate(firstDay.getDate() + i);
        currentWeekDates.push(d.toISOString().split('T')[0]);
    }
    

    const employeeRowMap = new Map();
    document.querySelectorAll('.calendar-row[data-employee-id]').forEach(row => {
        employeeRowMap.set(row.dataset.employeeId, row);
    });

    for (const employeeSchedule of copiedSchedules) {
        const employeeId = employeeSchedule.employee_id;
        const employeeRow = employeeRowMap.get(employeeId);
        if (!employeeRow || employeeRow.querySelector('.vacation-confirmed')) {
            continue;
        }

        for (let i = 0; i < employeeSchedule.schedules.length; i++) {
            const sourceSchedule = employeeSchedule.schedules[i];
            const targetDate = currentWeekDates[i];
            
            if (!sourceSchedule.start_time && !sourceSchedule.end_time) {

                continue;
            }

            const data = {
                employee_id: employeeId,
                date: targetDate,
                start_time: sourceSchedule.start_time,
                end_time: sourceSchedule.end_time,
            };
            schedulesToSave.push(data);
            const targetCell = employeeRow.querySelector(`[data-date="${targetDate}"]`);
            if (targetCell) {
                const startInput = targetCell.querySelector('[data-time-type="start"]');
                const endInput = targetCell.querySelector('[data-time-type="end"]');
                if (startInput) startInput.value = data.start_time;
                if (endInput) endInput.value = data.end_time;
                updateHoursDisplay(startInput, endInput);
            }
        }
    }

    if (schedulesToSave.length > 0) {
        fetch('/admin/calendar/save-multiple-schedules', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ schedules: schedulesToSave })
        })
        .then(response => {
            if (!response.ok) {
                return response.text().then(text => { throw new Error(text) });
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                alert('The schedule has been successfully inserted and saved!');
                updatePublishButton(true);
                updateTotalHoursAll();
                window.location.reload(); 
            } else {
                alert('Error saving schedule.');
            }
        })
        .catch(error => {
            alert('Error saving schedule.');
        });
    }
});

        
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

        document.getElementById('todayBtn').addEventListener('click', () => {
            window.location.href = window.location.pathname;
        });

        document.getElementById('prevWeekBtn').addEventListener('click', () => {
            const newDate = new Date(currentDate);
            newDate.setDate(newDate.getDate() - 7);
            window.location.href = `?date=${newDate.toISOString().split('T')[0]}`;
        });

        document.getElementById('nextWeekBtn').addEventListener('click', () => {
            const newDate = new Date(currentDate);
            newDate.setDate(newDate.getDate() + 7);
            window.location.href = `?date=${newDate.toISOString().split('T')[0]}`;
        });

        if (publishBtn) {
            publishBtn.addEventListener('click', function() {
                const currentDateStr = '{{ $currentDate }}';
                fetch('/admin/calendar/publish', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ date: currentDateStr })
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

        document.querySelectorAll('.work-time-input').forEach(input => {
            input.addEventListener('blur', function() {
                const employeeId = this.dataset.employeeId;
                const date = this.dataset.date;
                const timeType = this.dataset.timeType;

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
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(data)
                })
                .then(response => {
                    if (!response.ok) {
                        return response.text().then(text => { throw new Error(text) });
                    }
                    return response.json();
                })
                .then(data => {
                    const cell = input.closest('.flex-col');
                    const employeeRow = input.closest('.calendar-row');

                    if (data.schedule) {
                        updateHoursDisplay(cell.querySelector('[data-time-type="start"]'), cell.querySelector('[data-time-type="end"]'));
                        updateWeeklyTotal(employeeRow);
                        updatePublishButton(true);
                        updateTotalHoursAll();
                    } else {
                        const totalHoursElement = cell.querySelector('.total-hours-display');
                        if (totalHoursElement) totalHoursElement.textContent = '';
                        updateWeeklyTotal(employeeRow);
                        updateTotalHoursAll();
                    }
                })
                .catch(error => console.error('Error with saving data:', error));
            });
        });
    });
</script>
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
