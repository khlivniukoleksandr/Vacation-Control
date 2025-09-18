@extends('app')

@section('content')
    <div class="flex">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>
        <div class="relative full-calendar-wrapper">
            <a href="#" id="publish-schedule-btn"
                class="hidden inline-flex absolute top-[50px] right-20 items-center button button-add">
                Publish
            </a>
            <div id="calendar" class="flex pt-[50px] px-20">
            </div>
        </div>
    </div>

    <script>

        window.calendarResources = {!! $resourcesJson !!};
        window.workSchedules = {!! $workSchedulesJson !!};
        window.vacations = {!! $vacationsJson !!};

        window.publishSchedule = "{{ route('calendar.publish') }}";
        window.storeUrl = "{{ route('calendar.store') }}";
        window.updateUrlBase = "{{ route('calendar.update', ['calendar' => 'PLACEHOLDER']) }}".replace('PLACEHOLDER', '');
    </script>
@endsection
