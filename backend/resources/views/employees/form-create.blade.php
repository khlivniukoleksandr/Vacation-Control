    <form action="{{ route('employees.store') }}" method="POST" class="form-create" x-data="{ contacts: {{ json_encode(old('contact_info', [])) }} }">
        @csrf
        <div class="create-form-wrapper">
            <div class="employee-create-first-column">


                <label class="@error('email') label-error @enderror">Email*
                    <input type="email" name="email" placeholder="Email"
                        class="rounded-lg @error('email') input-error @enderror" value="{{ old('email') }}">
                </label>
                @error('email')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label class="@error('password') label-error @enderror">Password*
                    <input type="password" name="password" placeholder="Password"
                        class="rounded-lg @error('password') input-error @enderror">
                </label>
                @error('password')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label class="form-create-label @error('first_name') label-error @enderror">First Name*
                    <input type="text" name="first_name"
                        class="rounded-lg @error('first_name') input-error @enderror" placeholder="First Name"
                        value="{{ old('first_name', $employee->first_name) }}">
                </label>
                @error('first_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror


                <label class="form-create-label @error('last_name') label-error @enderror"> Last Name*
                    <input type="text" name="last_name" class="rounded-lg @error('last_name') input-error @enderror"
                        placeholder="Last Name" value="{{ old('last_name', $employee->last_name) }}">
                </label>
                @error('last_name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <label class="form-create-label">Birth Date
                    <input type="date" name="date_of_birth" class="rounded-lg" max="{{ now()->toDateString() }}"
                        value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}">
                </label>
                @if ($errors->has('date_of_birth'))
                    <span class="text-danger">{{ $errors->first('date_of_birth') }}</span>
                @endif



                <label class="form-create-label">Place of birth
                    <input type="text" name="place_of_birth" class="rounded-lg" placeholder="City"
                        value="{{ old('place_of_birth', $employee->place_of_birth) }}">
                </label>

                <label class="form-create-label">Sex
                    <select name="sex" class="rounded-lg">
                        <option value="M">M</option>
                        <option value="F">F</option>
                    </select>
                </label>

                <label class="form-create-label @error('hiring_date') label-error @enderror">Hiring Date*
                    <input type="date" name="hiring_date"
                        class=" mb-[15px] rounded-lg @error('hiring_date') input-error @enderror"
                        value="{{ old('hiring_date', optional($employee->hiring_date)->format('Y-m-d')) }}">
                </label>
                @error('hiring_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <div x-data="{ isPermanent: {{ old('is_permanent', $employee->is_permanent) ? 'true' : 'false' }} }" class="flex flex-col">

                    <label class="flex items-center gap-2">
                        <input type="hidden" name="is_permanent" value="0">
                        <input type="checkbox" name="is_permanent" value="1" x-model="isPermanent" class="rounded">
                        <span>Permanent contract</span>
                    </label>

                    <label class="form-create-label @error('contract_end_date') label-error @enderror">Contract end
                        date*
                        
                        <input type="date" name="contract_end_date" :disabled="isPermanent"
                            :class="isPermanent
                                ?
                                'bg-gray-100 text-gray-500 cursor-not-allowed' :
                                'bg-white text-black border-gray-400'
                            @error('contract_end_date') input-error @enderror"
                            class="rounded-lg"
                            value="{{ old('contract_end_date', optional($employee->contract_end_date)->format('Y-m-d')) }}">
                    </label>
                    @error('contract_end_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <label class="form-create-label  @error('hours_per_week') label-error @enderror">Hours per week*
                    <input type="number" name="hours_per_week" class="rounded-lg @error('hours_per_week') input-error @enderror"
                        value="{{ old('hours_per_week', $employee->hours_per_week) }}">
                </label>
                @error('hours_per_week')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="employee-create-second-column">
                <label class="form-create-label">Passport №
                    <input type="text" name="passport_number" class="rounded-lg"
                        value="{{ old('passport_number', $employee->passport_number) }}">
                </label>

                <label class="form-create-label"> Passport expiration date
                    <input type="date" name="passport_expiration_date" class="rounded-lg"
                        value="{{ old('passport_expiration_date', optional($employee->passport_expiration_date)->format('Y-m-d')) }}">
                </label>

                <label class="form-create-label">BSN
                    <input type="text" name="bsn" class="rounded-lg" value="{{ old('bsn', $employee->bsn) }}">
                </label>

                <label for="city-input">City</label>
                <input type="text" id="city-input" name="city_name" autocomplete="off" class="rounded-lg"
                    value="{{ old('city_name', optional($employee->city)->name) }}">
                <input type="hidden" id="city-id" name="city_id" class="rounded-lg"
                    value="{{ old('city_id', $employee->city_id ?? '') }}">
                <div id="city-suggestions-container"></div>

                <label class="form-create-label">Postcode
                    <input type="text" name="postcode" class="rounded-lg"
                        value="{{ old('postcode', $employee->postcode) }}">
                </label>

                <label class="form-create-label">Address
                    <input type="text" name="street" class="rounded-lg"
                        value="{{ old('street', $employee->street) }}">
                </label>

                <label class="form-create-label">IBAN
                    <input type="text" name="iban" class="rounded-lg"
                        value="{{ old('iban', $employee->iban) }}">
                </label>

                <label class="form-create-label">Bank account name
                    <input type="text" name="bank_account_name" class="rounded-lg"
                        value="{{ old('bank_account_name', $employee->bank_account_name) }}">
                </label>
            </div>

            <div class="contact-form">
                <button type="button" @click="contacts.push({ type: '', contact: '' })"
                    class="button button-edit" style="width: 150px;margin-top: 20px;">Add contact</button>
                <template x-for="(contact, index) in contacts" :key="index">
                    <div class="mt-5 flex gap-[5px]">
                        <select :name="'contact_info[' + index + '][type]'" x-model="contact.type" class="rounded-lg">
                            <option value="telephone">Tel</option>
                            <option value="messenger">Messenger</option>
                            <option value="email">Email</option>
                        </select>
                        <input type="text" :name="'contact_info[' + index + '][contact]'" class="rounded-lg"
                            x-model="contact.contact" placeholder="Enter contact" required>
                        <button type="button" @click="contacts.splice(index, 1)">
                            <svg width="20" height="20" class="svg-delete">
                                <use href="/img/icons.svg#icon-bin"></use>
                            </svg>
                        </button>
                    </div>
                </template>

            </div>

        </div>

        <button type="submit" 
            class="button bg-green-600 hover:bg-green-700 text-white font-semibold button-submit">Submit</button>
    </form>

    {{-- <script src="/js/city-autocomplete.js"></script> --}}
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const input = document.getElementById("city-input");
            const hiddenId = document.getElementById("city-id");
            const suggestionsContainer = document.getElementById(
                "city-suggestions-container"
            );
            if (!input || !hiddenId || !suggestionsContainer) return;

            const fetchCities = (query) => {
                if (query.length < 2) {
                    suggestionsContainer.innerHTML = "";
                    return;
                }

                fetch(`/cities/search?query=${encodeURIComponent(query)}`)
                    .then((response) => response.json())
                    .then((cities) => {
                        let html = "<ul>";
                        cities.forEach((city) => {
                            html += `<li data-id="${city.id}">${city.name}</li>`;
                        });
                        html += "</ul>";

                        suggestionsContainer.innerHTML = html;

                        suggestionsContainer.querySelectorAll("li").forEach((li) => {
                            li.addEventListener("mousedown", (e) => {
                                e.preventDefault();
                                input.value = li.textContent;
                                hiddenId.value = li.dataset.id;
                                suggestionsContainer.innerHTML = "";
                            });
                        });
                    });
            };

            input.addEventListener("input", () => {
                const query = input.value.trim();
                hiddenId.value = "";
                fetchCities(query);
            });

            input.addEventListener("blur", () => {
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
        });
    </script>
