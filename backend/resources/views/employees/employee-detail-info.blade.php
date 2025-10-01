<form method="POST" action="{{ route('employees.update', $employee) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
{{-- При x-show="!editing" відображається в режимі перегляду,
При x-show="editing" - режим редагування відображається інпут для зміни інформації  --}}
    <ul class="employee-detail-list">
        {{-- Фото --}}
        <li class="employee-detail-list-item flex-col items-start pt-5 pb-5 border-b border-gray-200">
            {{-- Відображення --}}
            <div x-show="!editing" class="flex items-center">
                @if ($employee->avatar)
                    <img src="{{ asset('storage/' . $employee->avatar) }}" alt="Avatar"
                        class="w-[150px] h-[150px] rounded-full object-cover shadow-md"
                        loading="lazy" decoding="async">
                @else
                    <span
                        class="w-[150px] h-[150px] rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm">No
                        Photo</span>
                @endif
            </div>

            {{-- Редагування --}}
            <div x-show="editing" class="flex flex-col space-y-4 w-full" x-data="{ newAvatarPreview: null }">

                <div class="flex items-center">
                    <template x-if="newAvatarPreview">
                        <img :src="newAvatarPreview" alt="New Avatar Preview"
                            class="w-[150px] h-[150px] rounded-full object-cover shadow-md">
                    </template>
                    <template x-if="!newAvatarPreview">
                        @if ($employee->avatar)
                            <img src="{{ asset('storage/' . $employee->avatar) }}" alt="Current Avatar"
                                class="w-[150px] h-[150px] rounded-full object-cover shadow-md">
                        @else
                            <span
                                class="w-[150px] h-[150px] rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-sm">No
                                Photo</span>
                        @endif
                    </template>
                </div>

                {{-- Завантаженя нового фото --}}
                <label class="block form-create-label mt-4">Upload new photo
                    <input type="file" name="avatar" accept="image/*" x-ref="avatarInput" {{-- Динамічно оновлення вибраного фото --}}
                        x-on:change="
                       newAvatarPreview = null;
                       const file = $refs.avatarInput.files[0];
                       if (file) {
                           const reader = new FileReader();
                           reader.onload = (e) => {
                               newAvatarPreview = e.target.result;
                           };
                           reader.readAsDataURL(file);
                       }
                   "
                        class="mt-1 block w-full text-sm text-gray-500
                          file:mr-4 file:py-2 file:px-4
                          file:rounded-full file:border-0
                          file:text-sm file:font-semibold
                          file:bg-indigo-50 file:text-indigo-700
                          hover:file:bg-indigo-100 cursor-pointer">
                </label>

                @error('avatar')
                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                @enderror
            </div>
        </li>

        {{-- First name --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">First name</span>
            <span x-show="!editing">{{ $employee->first_name }}</span>
            <input x-show="editing" type="text" name="first_name" class="rounded-lg w-full"
                value="{{ $employee->first_name }}">
        </li>

        {{-- Last Name --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Last name</span>
            <span x-show="!editing">{{ $employee->last_name }}</span>
            <input x-show="editing" type="text" name="last_name" class="rounded-lg w-full"
                value="{{ $employee->last_name }}">
        </li>
        
        {{-- Birth date --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Date of birth</span>
            <span x-show="!editing">{{ $employee->date_of_birth?->format('Y-m-d') ?? '-' }}</span>
            <input x-show="editing" type="text" placeholder="Select date" name="date_of_birth"
                class="date-input-field rounded-lg w-full"
                value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}">
        </li>

        {{-- Place of birth --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Place of birth</span>
            <span x-show="!editing">{{ $employee->place_of_birth ?? '-' }}</span>
            <input x-show="editing" type="text" name="place_of_birth" class="rounded-lg w-full"
                value="{{ $employee->place_of_birth }}">
        </li>

        {{-- Gender(Sex) --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Gender</span>
            <span x-show="!editing">{{ $employee->sex }}</span>
            <select x-show="editing" name="sex" class="rounded-lg w-full">
                <option value="M">M</option>
                <option value="F">F</option>
            </select>
        </li>

        {{-- Hiring date --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Hiring date</span>
            <span x-show="!editing">{{ $employee->hiring_date->format('Y-m-d') }}</span>
            <input x-show="editing" type="text" placeholder="Select date" name="hiring_date" id="hiring_date_input"
                class="date-input-field rounded-lg w-full"
                value="{{ \Carbon\Carbon::parse($employee->hiring_date)->format('Y-m-d') }}">
        </li>

        {{-- Contract end date --}}
        <li class="employee-detail-list-item flex">
            <span class="employee-detail-list-item-title">Contract end date</span>
            <span x-show="!editing">{{ $employee->isPermanentContract() }}</span>

            {{-- Якщо натиснути чекбокс Is Permanent - То поле contract_end date стає недоступним для запису --}}
            <div x-data="{ isPermanent: {{ old('is_permanent', $employee->is_permanent) ? 'true' : 'false' }} }" class="flex flex-col">
                <label x-show="editing">Permanent contract
                    <input type="hidden" name="is_permanent" value="0" class="rounded">
                    <input type="checkbox" name="is_permanent" value="1" class="rounded" x-model="isPermanent"
                        {{ old('is_permanent', $employee->is_permanent) ? 'checked' : '' }}>
                </label>
                <input x-show="editing" type="text" name="contract_end_date"
                    class="date-input-field rounded-lg w-full" id="contract_end_date_input" :disabled="isPermanent"
                    :class="isPermanent
                        ?
                        'bg-gray-100 text-gray-500 cursor-not-allowed' :
                        'bg-white text-black border-gray-400'"
                    value="{{ \Carbon\Carbon::parse($employee->contract_end_date)->format('Y-m-d') }}">
            </div>
        </li>

        {{-- Hours per week --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Hours per week:</span>
            <span x-show="!editing">{{ $employee->hours_per_week }} hours</span>
            <input x-show="editing" type="number" name="hours_per_week" class="rounded-lg w-full"
                value="{{ $employee->hours_per_week }}">
        </li>

        {{-- Passport № --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Passport №</span>
            <span x-show="!editing">{{ $employee->passport_number ?? '-' }}</span>
            <input x-show="editing" type="text" name="passport_number" class="rounded-lg w-full"
                value="{{ $employee->passport_number }}">
        </li>

        {{-- Passport expiration date --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Expiration date</span>
            <span x-show="!editing">{{ $employee->passport_expiration_date?->format('Y-m-d') ?? '-' }}</span>
            <input x-show="editing" type="text" placeholder="Select date" name="passport_expiration_date"
                class="date-input-field rounded-lg w-full"
                value="{{ optional($employee->passport_expiration_date)?->format('Y-m-d') }}">
        </li>

        {{-- BSN --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">BSN</span>
            <span x-show="!editing">{{ $employee->bsn ?? '-' }}</span>
            <input x-show="editing" type="text" name="bsn" class="rounded-lg w-full"
                value="{{ $employee->bsn }}">
        </li>

        {{-- Address --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Address</span>
            <span x-show="!editing">{{ $employee->street ?? '-' }}</span>
            <input x-show="editing" type="text" name="street" class="rounded-lg w-full"
                value="{{ $employee->street }}">
        </li>

        {{-- Postcode --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Postcode</span>
            <span x-show="!editing">{{ $employee->postcode ?? '-' }}</span>
            <input x-show="editing" type="text" name="postcode" class="rounded-lg w-full"
                value="{{ $employee->postcode }}">
        </li>

        {{-- City. Якщо місто вже у БД , при введенні даних буде здійснюватись пошук і у разі збігу буде випадаюче меню з можливістю вибору міста.
        Якщо збігів немає - при втарті фокусу введене місто буде записано та додано автоматично --}}
        <li class="employee-detail-list-item-city">
            <div class="employee-detail-list-item relative">
                <span class="employee-detail-list-item-title">City</span>
                <span x-show="!editing">{{ $employee->city->name ?? '-' }}</span>

                <input x-show="editing" id="city-input" type="text" name="city_name" autocomplete="off"
                    class="rounded-lg w-full" value="{{ old('city_name', optional($employee->city)->name) }}">
                <input x-show="editing" type="hidden" id="city-id" name="city_id" class="rounded-lg w-full"
                    value="{{ old('city_id', $employee->city_id) }}">
            </div>
            {{-- Контейнер що відповідає за відображення випадаючого меню міст --}}
            <div id="city-suggestions-container"
                    class="absolute z-10 w-full lg:ml-[110px] lg:w-[220px] mt-1 bg-white border border-gray-200 rounded-lg shadow-lg max-h-48 overflow-y-auto">
            </div>
        </li>

        {{-- Iban --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">IBAN</span>
            <span x-show="!editing">{{ $employee->iban }}</span>
            <input x-show="editing" type="text" name="iban" class="rounded-lg w-full"
                value="{{ $employee->iban }}">
        </li>

        {{-- Bank account name --}}
        <li class="employee-detail-list-item">
            <span class="employee-detail-list-item-title">Account holder</span>
            <span x-show="!editing">{{ $employee->bank_account_name ?? '-' }}</span>
            <input x-show="editing" type="text" name="bank_account_name" class="rounded-lg w-full"
                value="{{ $employee->bank_account_name }}">
        </li>
    </ul>
    <button x-show="editing" type="submit"
        class="button bg-green-600 hover:bg-green-700 text-white font-semibold ml-auto mt-5">Save</button>
</form>

<script src="/js/datepicker-date.js" defer></script>
