<form action="{{ route('employees.store') }}" method="POST"
    class="form-create w-full max-w-4xl p-4 md:p-6 lg:p-0 bg-white lg:bg-transparent shadow-md lg:shadow-none rounded-lg"
    x-data="{ contacts: {{ json_encode(old('contact_info', [])) }} }" enctype="multipart/form-data">
    @csrf
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-x-12 gap-y-6">
        <div class="employee-create-first-column space-y-6">
            {{-- Email --}}
            <label class="block @error('email') label-error @enderror">Email*
                <input type="email" name="email" placeholder="Email"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('email') input-error @enderror"
                    value="{{ old('email') }}">
            </label>
            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            {{-- Password --}}
            <label class="block @error('password') label-error @enderror">Password*
                <input type="password" name="password" placeholder="Password"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('password') input-error @enderror">
            </label>
            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            {{-- First Name --}}
            <label class="block form-create-label @error('first_name') label-error @enderror">First Name*
                <input type="text" name="first_name"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('first_name') input-error @enderror"
                    placeholder="First Name" value="{{ old('first_name', $employee->first_name) }}">
            </label>
            @error('first_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            {{-- Last Name --}}
            <label class="block form-create-label @error('last_name') label-error @enderror"> Last Name*
                <input type="text" name="last_name"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('last_name') input-error @enderror"
                    placeholder="Last Name" value="{{ old('last_name', $employee->last_name) }}">
            </label>
            @error('last_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            {{-- Avatar --}}
            <label class="block form-create-label @error('avatar') label-error @enderror">Employee Avatar
    <input type="file" name="avatar" accept="image/*"
           class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50
                  file:mr-4 file:py-2 file:px-4
                  file:rounded-full file:border-0
                  file:text-sm file:font-semibold
                  file:bg-indigo-50 file:text-indigo-700
                  hover:file:bg-indigo-100 cursor-pointer">
</label>

            {{-- Birth Date --}}
            <label class="block form-create-label">Birth Date
                <input type="text" placeholder="Select date" name="date_of_birth"
                    class="date-input-field mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    max="{{ now()->toDateString() }}"
                    value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}">
            </label>
            @if ($errors->has('date_of_birth'))
                <span class="text-danger">{{ $errors->first('date_of_birth') }}</span>
            @endif

            {{-- Place of birth --}}
            <label class="block form-create-label">Place of birth
                <input type="text" name="place_of_birth"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    placeholder="City" value="{{ old('place_of_birth', $employee->place_of_birth) }}">
            </label>

            {{-- Sex --}}
            <label class="block form-create-label">Sex
                <select name="sex"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                    <option value="M">M</option>
                    <option value="F">F</option>
                </select>
            </label>

            {{-- Hiring Date --}}
            <label class="block form-create-label @error('hiring_date') label-error @enderror">Hiring Date*
                <input type="text" placeholder="Select date" name="hiring_date"
                    class="date-input-field mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('hiring_date') input-error @enderror"
                    id="hiring_date_input"
                    value="{{ old('hiring_date', optional($employee->hiring_date)->format('Y-m-d')) }}">
            </label>
            @error('hiring_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            <div class="flex flex-col space-y-4">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="hidden" name="is_permanent" value="0">
                    <input type="checkbox" name="is_permanent" value="1" class="rounded" id="is_permanent_checkbox"
                        {{ old('is_permanent', $employee->is_permanent) ? 'checked' : '' }}>
                    <span>Permanent contract</span>
                </label>

                <label class="block form-create-label @error('contract_end_date') label-error @enderror">Contract end
                    date*
                    <input type="text" placeholder="Select date" name="contract_end_date"
                        id="contract_end_date_input"
                        class="date-input-field mt-1 block w-full rounded-lg shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('contract_end_date') input-error @enderror {{ old('is_permanent', $employee->is_permanent) ? 'bg-gray-100 text-gray-500 cursor-not-allowed' : 'bg-white text-gray-900 border-gray-300' }}"
                        {{ old('is_permanent', $employee->is_permanent) ? 'disabled' : '' }}
                        value="{{ old('contract_end_date', optional($employee->contract_end_date)->format('Y-m-d')) }}">
                </label>
                @error('contract_end_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="employee-create-second-column relative space-y-6">
            {{-- Hours per week --}}
            <label class="block form-create-label @error('hours_per_week') label-error @enderror">Hours per week*
                <input type="number" name="hours_per_week"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 @error('hours_per_week') input-error @enderror"
                    value="{{ old('hours_per_week', $employee->hours_per_week) }}">
            </label>
            @error('hours_per_week')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            {{-- Passport № --}}
            <label class="block form-create-label">Passport №
                <input type="text" name="passport_number"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('passport_number', $employee->passport_number) }}">
            </label>

            {{-- Passport expiration date --}}
            <label class="block form-create-label"> Passport expiration date
                <input type="text" placeholder="Select date" name="passport_expiration_date"
                    class="date-input-field mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('passport_expiration_date', optional($employee->passport_expiration_date)->format('Y-m-d')) }}">
            </label>

            {{-- BSN --}}
            <label class="block form-create-label">BSN
                <input type="text" name="bsn"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('bsn', $employee->bsn) }}">
            </label>

            {{-- City --}}
            <div class="relative">
                <label for="city-input">City</label>
                <input type="text" id="city-input" name="city_name" autocomplete="off"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('city_name', optional($employee->city)->name) }}">
                <input type="hidden" id="city-id" name="city_id"
                    value="{{ old('city_id', $employee->city_id ?? '') }}">
                <div id="city-suggestions-container"
                    class="absolute z-10 w-full mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-48 overflow-y-auto">
                </div>
            </div>

            {{-- Postcode --}}
            <label class="block form-create-label">Postcode
                <input type="text" name="postcode"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('postcode', $employee->postcode) }}">
            </label>

            {{-- Address --}}
            <label class="block form-create-label">Address
                <input type="text" name="street"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('street', $employee->street) }}">
            </label>

            {{-- IBAN --}}
            <label class="block form-create-label">IBAN
                <input type="text" name="iban"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('iban', $employee->iban) }}">
            </label>

            {{-- Bank account name --}}
            <label class="block form-create-label">Bank account name
                <input type="text" name="bank_account_name"
                    class="mt-1 block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                    value="{{ old('bank_account_name', $employee->bank_account_name) }}">
            </label>
        </div>

        <div class="contact-form mt-8 lg:mt-5 lg:order-last">
            <button type="button" @click="contacts.push({ type: '', contact: '' })"
                class="button button-edit w-full sm:w-auto px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-colors">
                Add contact
            </button>
            <div class="space-y-4 mt-12">
                <template x-for="(contact, index) in contacts" :key="index">
                    <div class="flex items-center gap-3">
                        <select :name="'contact_info[' + index + '][type]'" x-model="contact.type"
                            class="flex-shrink-0 w-1/3 rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            <option value="telephone">Tel</option>
                            <option value="messenger">Messenger</option>
                            <option value="email">Email</option>
                        </select>
                        <input type="text" :name="'contact_info[' + index + '][contact]'"
                            class=" w-full flex-grow rounded-lg border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50"
                            x-model="contact.contact" placeholder="Enter contact" required>
                        <button type="button" @click="contacts.splice(index, 1)"
                            class="text-gray-500 hover:text-red-500 transition-colors">
                            <svg width="20" height="20" class="svg-delete fill-current">
                                <use href="/img/icons.svg#icon-bin"></use>
                            </svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>
    </div>
    <div class="mt-8 flex">
        <button type="submit"
            class="button bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-md transition-colors w-full sm:w-auto px-6 py-3">Submit</button>
    </div>
</form>

{{-- Стилі для input type="date" --}}
<script src="/js/datepicker-date.js" defer></script>
{{-- --- --}}

{{-- Скрипт для автодоповнення та пошуку за місто (Поле City). Якщо місто існує відбувається пошук та викликається випадаюче меню
Якщо міста не існує то при втраті фокусу запис робиться в БД --}}
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const input = document.getElementById("city-input");
        const hiddenId = document.getElementById("city-id");
        const suggestionsContainer = document.getElementById("city-suggestions-container");

        if (input && hiddenId && suggestionsContainer) {
            const fetchCities = (query) => {
                if (query.length < 2) {
                    suggestionsContainer.innerHTML = "";
                    suggestionsContainer.style.display = 'none';
                    return;
                }

                fetch(`/cities/search?query=${encodeURIComponent(query)}`)
                    .then((response) => response.json())
                    .then((cities) => {
                        suggestionsContainer.innerHTML = "";
                        if (cities.length > 0) {
                            let html = "<ul>";
                            cities.forEach((city) => {
                                html +=
                                    `<li class="px-4 py-2 hover:bg-gray-100 cursor-pointer" data-id="${city.id}">${city.name}</li>`;
                            });
                            html += "</ul>";
                            suggestionsContainer.innerHTML = html;
                            suggestionsContainer.style.display = 'block';
                        } else {
                            suggestionsContainer.style.display = 'none';
                        }
                    });
            };

            input.addEventListener("input", () => {
                const query = input.value.trim();
                hiddenId.value = "";
                fetchCities(query);
            });

            input.addEventListener("blur", () => {
                setTimeout(() => {
                    suggestionsContainer.innerHTML = "";
                    suggestionsContainer.style.display = 'none';
                }, 200);

                const query = input.value.trim();
                if (query.length > 0 && hiddenId.value === "") {
                    const formData = new FormData();
                    formData.append("name", query);
                    formData.append("_token", "{{ csrf_token() }}");

                    fetch("/cities/store", {
                            method: "POST",
                            body: formData,
                        })
                        .then((response) => response.json())
                        .then((city) => {
                            hiddenId.value = city.id;
                        });
                }
            });

            suggestionsContainer.addEventListener('mousedown', (e) => {
                const li = e.target.closest('li');
                if (li) {
                    input.value = li.textContent;
                    hiddenId.value = li.dataset.id;
                    suggestionsContainer.innerHTML = "";
                    suggestionsContainer.style.display = 'none';
                }
            });
        }

// 
// Скрипт для автоматичного розрахування Contract end date на рік від вказаного hiring date
        const hiringDateInput = document.getElementById('hiring_date_input');
        const contractEndDateInput = document.getElementById('contract_end_date_input');
        const permanentCheckbox = document.getElementById('is_permanent_checkbox');

        if (!hiringDateInput || !contractEndDateInput || !permanentCheckbox) return;


        function calculateContractEndDate() {

            if (permanentCheckbox.checked) {
                contractEndDateInput.value = '';
                return;
            }

            const hiringDateValue = hiringDateInput.value;
            if (!hiringDateValue) {
                contractEndDateInput.value = '';
                return;
            }


            let date = new Date(hiringDateValue + 'T00:00:00');

            if (isNaN(date.getTime())) {
                contractEndDateInput.value = '';
                return;
            }


            date.setFullYear(date.getFullYear() + 1);

            const year = date.getFullYear();
            const month = (date.getMonth() + 1).toString().padStart(2, '0');
            const day = date.getDate().toString().padStart(2, '0');

            contractEndDateInput.value = `${year}-${month}-${day}`;
        }


        function updateContractDateState() {
            if (permanentCheckbox.checked) {
                contractEndDateInput.setAttribute('disabled', 'disabled');

                contractEndDateInput.classList.add('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');
                contractEndDateInput.classList.remove('bg-white', 'text-gray-900', 'border-gray-300');
            } else {
                contractEndDateInput.removeAttribute('disabled');

                contractEndDateInput.classList.remove('bg-gray-100', 'text-gray-500', 'cursor-not-allowed');
                contractEndDateInput.classList.add('bg-white', 'text-gray-900', 'border-gray-300');
            }
        }

        permanentCheckbox.addEventListener('change', function() {
            updateContractDateState();

            if (!this.checked) {
                calculateContractEndDate();
            } else {
                contractEndDateInput.value = '';
            }
        });

        hiringDateInput.addEventListener('input', calculateContractEndDate);
        hiringDateInput.addEventListener('change', calculateContractEndDate);
        hiringDateInput.addEventListener('blur', calculateContractEndDate);

        updateContractDateState();
        if (hiringDateInput.value && !contractEndDateInput.value && !permanentCheckbox.checked) {
            calculateContractEndDate();
        }
    });
</script>
