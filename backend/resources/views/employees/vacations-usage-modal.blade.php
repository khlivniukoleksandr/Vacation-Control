{{-- Модальне вікно для додавання відпустки --}}

<div x-show="showVacationModal" x-transition x-cloak
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div @click.away="showVacationModal = false"
        class="bg-white rounded-lg shadow-lg w-full max-w-2xl max-h-[80vh] overflow-y-auto p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold">Add Vacation</h2>
            <button @click="showVacationModal = false" class="text-gray-500 hover:text-gray-700">✕</button>
        </div>
        <p><strong>Vacation Days Left:</strong> {{ $employee->vacation_days }} days</p>


        <form method="POST"
            action="@if (Auth::user()->role === 'admin') {{ route('vacations.usage.store', $employee) }}
            @else {{ route('user.vacations.store') }} @endif"
            class="space-y-4">

            @csrf
            <div class="flex gap-5">

                <div>
                    <label for="start_date" class="block text-sm font-medium text-gray-700">Start</label>
                    @php
                        $minDate =
                            auth()->user()->role !== 'admin'
                                ? \Carbon\Carbon::now()->addDays(15)->format('Y-m-d')
                                : null;
                    @endphp


                    <input type="date" name="start_date" id="start_date" value="{{ old('start_date') }}"
                        min="{{ $minDate }}"
                        class="mt-1 block w-full rounded-md shadow-sm sm:text-sm {{ $errors->has('start_date') ? 'border-red-500 ring-red-500' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500' }}"
                        required>

                    @error('start_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>


                <div>
                    <label for="end_date" class="block text-sm font-medium text-gray-700">End</label>
                    <input type="date" name="end_date" id="end_date" value="{{ old('end_date') }}"
                        class="mt-1 block w-full rounded-md shadow-sm sm:text-sm 
                        {{ $errors->has('end_date') ? 'border-red-500 ring-red-500' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-500' }}"
                        required>
                    @error('end_date')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror

                </div>
            </div>
            @if (session('alert'))
                <script>
                    alert(@json(session('alert')));
                </script>
            @endif


            @if (Auth::user()->role === 'admin')
                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status"
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        <option value="requested" selected>Requested</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="declined">Declined</option>
                    </select>

                </div>
            @endif


            <div>
                <label for="comment" class="block text-sm font-medium text-gray-700">Comment</label>
                <textarea name="comment" id="comment" rows="4"
                    class="resize-none mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
                    required>{{ old('comment') }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end">
                <button type="submit" class="button button-edit">
                    Add
                </button>
            </div>
        </form>

    </div>
</div>
<script>
    const startInput = document.getElementById('start_date');
    const endInput = document.getElementById('end_date');

    startInput.addEventListener('change', function() {
        endInput.min = startInput.value;
        if (endInput.value < startInput.value) {
            endInput.value = startInput.value;
        }
    });
</script>
