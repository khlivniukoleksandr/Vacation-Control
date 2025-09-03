<form method="POST" action="{{ route('employees.update', $employee) }}">
                    @csrf
                    @method('PUT')

                    <ul class="employee-detail-list">

                        <li class="employee-detail-list-item" x-show="editing">
                            <span class="employee-detail-list-item-title">User:</span>
                            <select name="user_id" class="rounded-lg w-full">
                                <option value="" {{ is_null($employee->user_id) ? 'selected' : '' }}>
                                    Without user
                                </option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $employee->user_id === $user->id ? 'selected' : '' }}>
                                        {{ $user->name }} ({{ $user->email }})
                                    </option>
                                @endforeach

                            </select>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">First name:</span>
                            <span x-show="!editing">{{ $employee->first_name }}</span>
                            <input x-show="editing" type="text" name="first_name" class="rounded-lg w-full"
                                value="{{ $employee->first_name }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Last name:</span>
                            <span x-show="!editing">{{ $employee->last_name }}</span>
                            <input x-show="editing" type="text" name="last_name" class="rounded-lg w-full"
                                value="{{ $employee->last_name }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Date of birth:</span>
                            <span x-show="!editing">{{ $employee->date_of_birth->format('Y-m-d') }}</span>
                            <input x-show="editing" type="date" name="date_of_birth" class="rounded-lg w-full"
                                value="{{ \Carbon\Carbon::parse($employee->date_of_birth)->format('Y-m-d') }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Place of birth:</span>
                            <span x-show="!editing">{{ $employee->place_of_birth }}</span>
                            <input x-show="editing" type="text" name="place_of_birth" class="rounded-lg w-full"
                                value="{{ $employee->place_of_birth }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Gender:</span>
                            <span x-show="!editing">{{ $employee->sex }}</span>
                            <select x-show="editing" name="sex" class="rounded-lg w-full">
                                <option value="M">M</option>
                                <option value="F">F</option>
                            </select>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Hiring date:</span>
                            <span x-show="!editing">{{ $employee->hiring_date->format('Y-m-d') }}</span>
                            <input x-show="editing" type="date" name="hiring_date" class="rounded-lg w-full"
                                value="{{ \Carbon\Carbon::parse($employee->hiring_date)->format('Y-m-d') }}">
                        </li>

                        <li class="employee-detail-list-item flex">
                            <span class="employee-detail-list-item-title">Contract end date:</span>
                            <span x-show="!editing">{{ $employee->isPermanentContract() }}</span>

                            <div x-data="{ isPermanent: {{ old('is_permanent', $employee->is_permanent) ? 'true' : 'false' }} }" class="flex flex-col">
                                <label x-show="editing">Permanent contract
                                    <input type="hidden" name="is_permanent" value="0" class="rounded">
                                    <input type="checkbox" name="is_permanent" value="1" class="rounded"
                                        x-model="isPermanent"
                                        {{ old('is_permanent', $employee->is_permanent) ? 'checked' : '' }}>
                                </label>
                                <input x-show="editing" type="date" name="contract_end_date" class="rounded-lg w-full"
                                    :disabled="isPermanent"
                                    :class="isPermanent
                                        ?
                                        'bg-gray-100 text-gray-500 cursor-not-allowed' :
                                        'bg-white text-black border-gray-400'"
                                    value="{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('Y-m-d') }}">
                            </div>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Hours per week:</span>
                            <span x-show="!editing">{{ $employee->hours_per_week }} hours</span>
                            <input x-show="editing" type="number" name="hours_per_week" class="rounded-lg w-full"
                                value="{{ $employee->hours_per_week }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Passport №:</span>
                            <span x-show="!editing">{{ $employee->passport_number }}</span>
                            <input x-show="editing" type="text" name="passport_number" class="rounded-lg w-full"
                                value="{{ $employee->passport_number }}">
                        </li>
                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Expiration date:</span>
                            <span x-show="!editing">{{ $employee->passport_expiration_date->format('Y-m-d') }}</span>
                            <input x-show="editing" type="date" name="passport_expiration_date" class="rounded-lg w-full"
                                value="{{ optional($employee->passport_expiration_date)->format('Y-m-d') }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">BSN:</span>
                            <span x-show="!editing">{{ $employee->bsn }}</span>
                            <input x-show="editing" type="text" name="bsn" class="rounded-lg w-full"
                                value="{{ $employee->bsn }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Address:</span>
                            <span x-show="!editing">{{ $employee->street }}</span>
                            <input x-show="editing" type="text" name="street" class="rounded-lg w-full"
                                value="{{ $employee->street }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Postcode:</span>
                            <span x-show="!editing">{{ $employee->postcode }}</span>
                            <input x-show="editing" type="text" name="postcode" class="rounded-lg w-full"
                                value="{{ $employee->postcode }}">
                        </li>

                        <li class="employee-detail-list-item-city">
                            <div class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">City:</span>
                            <span x-show="!editing">{{ $employee->city->name }}</span>

                            <input x-show="editing" id="city-input" type="text" name="city_name" autocomplete="off"
                                class="rounded-lg w-full" value="{{ old('city_name', optional($employee->city)->name) }}">
                            <input x-show="editing" type="hidden" id="city-id" name="city_id" class="rounded-lg w-full"
                                value="{{ old('city_id', $employee->city_id ?? '') }}">
                                </div>
                            <div id="city-suggestions-container"></div>
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">IBAN:</span>
                            <span x-show="!editing">{{ $employee->iban }}</span>
                            <input x-show="editing" type="text" name="iban" class="rounded-lg w-full"
                                value="{{ $employee->iban }}">
                        </li>

                        <li class="employee-detail-list-item">
                            <span class="employee-detail-list-item-title">Account holder:</span>
                            <span x-show="!editing">{{ $employee->name }}</span>
                            <input x-show="editing" type="text" name="name" class="rounded-lg w-full"
                                value="{{ $employee->name }}">
                        </li>
                    </ul>
                    <button x-show="editing" type="submit"
                    class="button bg-green-600 hover:bg-green-700 text-white font-semibold ml-auto">Save</button>
                </form>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('city-input');
    const hiddenId = document.getElementById('city-id');
    const suggestionsContainer = document.getElementById('city-suggestions-container');
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    const fetchCities = (query) => {
        if (query.length < 2) {
            suggestionsContainer.innerHTML = '';
            return;
        }

        fetch(`/cities/search?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(cities => {
                let html = '<ul class="list-none p-0 m-0">';
                cities.forEach(city => {
                    html += `<li data-id="${city.id}" class="px-2 py-1 hover:bg-gray-100 cursor-pointer">${city.name}</li>`;
                });
                html += '</ul>';

                suggestionsContainer.innerHTML = html;

                suggestionsContainer.querySelectorAll('li').forEach(li => {
                    li.addEventListener('mousedown', (e) => {
                        e.preventDefault();
                        input.value = li.textContent;
                        hiddenId.value = li.dataset.id;
                        suggestionsContainer.innerHTML = '';
                    });
                });
            });
    };

    input.addEventListener('input', () => {
        const query = input.value.trim();
        hiddenId.value = '';
        fetchCities(query);
    });

    input.addEventListener('blur', () => {
        setTimeout(() => {
            const query = input.value.trim();

            if (query.length > 0 && hiddenId.value === '') {
                const formData = new FormData();
                formData.append('name', query);
                formData.append('_token', csrfToken);

                fetch('/cities/store', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: formData
                })
                .then(response => response.json())
                .then(city => {
                    hiddenId.value = city.id;
                })
                .catch(error => {
                    console.error('Error to create city:', error);
                });
            }
        }, 200);
    });
});
</script>