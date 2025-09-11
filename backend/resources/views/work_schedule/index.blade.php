@extends('app')

@section('content')
<div x-data="{ open: false, employeeId: '', date: '' }">
    <div class="flex">
        <div class="sidebar">
            @include('includes.sidebar')
        </div>

        <div id="calendar" class="flex-1"></div>
    </div>

</div>

<script>
    window.calendarResources = {!! $resourcesJson !!};
</script>
@endsection
