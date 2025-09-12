@extends('app')

@section('content')
<div class="flex">
    <div class="sidebar">
        @include('includes.sidebar')
    </div>
    <div class="relative">
    <a href="#" id="publish-schedule-btn"
               class="inline-flex absolute top-20 left-20 h-8 items-center gap-2 bg-green-500 hover:bg-green-600 text-white font-semibold py-2 px-5 rounded-lg shadow-md transition-all duration-300">
                
               <svg width="18" height="18" fill="#fff" class="svg-publish">
                <use href="/img/icons.svg#icon-checkmark"></use>
               </svg>
                Publish
            </a>
    <div id="calendar" class="flex pt-[50px] px-20">
    </div>
</div>
</div>

{{-- Модальне вікно --}}
<div x-data="{ open: false }" 
     x-show="open" 
     @open-modal.window="open = true" 
     @close-modal.window="open = false" 
     class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <h3 class="text-lg leading-6 font-medium text-gray-900" id="form-title">Add working hours</h3>
            
            <form id="schedule-form" method="POST" action="">
                @csrf
                <input type="hidden" name="employee_id" id="employee_id_input">
                <input type="hidden" name="date" id="date_input">
                <input type="hidden" name="schedule_id" id="schedule_id_input">
                <input type="hidden" name="_method" id="method_input" value="POST">

                <div class="mb-4">
                    <label for="start_time" class="block text-gray-700 text-sm font-bold mb-2">Start time</label>
                    <input type="time" name="start_time" id="start_time" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                
                <div class="mb-4">
                    <label for="end_time" class="block text-gray-700 text-sm font-bold mb-2">End time</label>
                    <input type="time" name="end_time" id="end_time" required class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                </div>
                
                <div class="flex justify-end mt-4">
                    <button type="button" id="delete-button" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded mr-2" style="display:none;">Delete</button>
                    <button type="button" @click="$dispatch('close-modal')" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mr-2">Close</button>
                    <button type="submit" id="submit-button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    window.calendarResources = {!! $resourcesJson !!};
    window.workSchedules = {!! $workSchedulesJson !!};
    window.vacations = {!! $vacationsJson !!};
    window.storeUrl = "{{ route('calendar.store') }}";
    window.updateUrlBase = "{{ url('admin/calendar') }}";
    window.publishSchedule = "{{ route('calendar.publish') }}";
</script>
@endsection