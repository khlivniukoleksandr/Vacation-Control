    <form action="{{ route('employees.store') }}" method="POST" class="form-create" x-data="{ contacts: {{ json_encode(old('contact_info', [])) }} }">
        @csrf
        <div class="create-form-wrapper">
            <div class="employee-create-first-column">


                <label>Email
                    <input type="email" name="email" placeholder="Email" class="rounded-lg" required
                        value="{{ old('email') }}">
                </label>

                <label>Password
                    <input type="password" name="password" placeholder="Пароль" class="rounded-lg" required>
                </label>

                <label>Username
                    <input type="text" name="name" placeholder="Username" class="rounded-lg" required
                        value="{{ old('name') }}">
                </label>


                <label class="form-create-label">First Name
                    <input type="text" name="first_name" required class="rounded-lg" placeholder="First Name"
                        value="{{ old('first_name', $employee->first_name) }}">
                </label>



                <label class="form-create-label"> Last Name
                    <input type="text" name="last_name" required class="rounded-lg" placeholder="Last Name"
                        value="{{ old('last_name', $employee->last_name) }}">
                </label>

                <label class="form-create-label">Birth Date
                    <input type="date" name="date_of_birth" required class="rounded-lg"
                        max="{{ now()->toDateString() }}"
                        value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}">
                </label>
                @if ($errors->has('date_of_birth'))
                    <span class="text-danger">{{ $errors->first('date_of_birth') }}</span>
                @endif



                <label class="form-create-label">Place of birth
                    <input type="text" name="place_of_birth" required class="rounded-lg" placeholder="City"
                        value="{{ old('place_of_birth', $employee->place_of_birth) }}">
                </label>

                <label class="form-create-label">Sex
                    <select name="sex" class="rounded-lg">
                        <option value="M">M</option>
                        <option value="F">F</option>
                    </select>
                </label>

                <label class="form-create-label">Hiring Date
                    <input type="date" name="hiring_date" class="rounded-lg"
                        value="{{ old('hiring_date', optional($employee->hiring_date)->format('Y-m-d')) }}">
                </label>

                <div x-data="{ isPermanent: {{ old('is_permanent', $employee->is_permanent) ? 'true' : 'false' }} }" class="flex flex-col gap-4">

                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="is_permanent" value="1" x-model="isPermanent" class="rounded">
                        <span>Permanent contract</span>
                    </label>

                    <label class="form-create-label">Contract end date
                        <input type="date" name="contract_end_date" :disabled="isPermanent"
                            :class="isPermanent
                                ?
                                'bg-gray-100 text-gray-500 cursor-not-allowed' :
                                'bg-white text-black border-gray-400'"
                            class="rounded-lg"
                            value="{{ old('contract_end_date', optional($employee->contract_end_date)->format('Y-m-d')) }}">
                    </label>
                </div>

                <label class="form-create-label">Hours per week
                    <input type="number" name="hours_per_week" required class="rounded-lg"
                        value="{{ old('hours_per_week', $employee->hours_per_week) }}">
                </label>
            </div>

            <div class="employee-create-second-column">
                <label class="form-create-label">Passport №
                    <input type="text" name="passport_number" required class="rounded-lg"
                        value="{{ old('passport_number', $employee->passport_number) }}">
                </label>

                <label class="form-create-label"> Passport expiration date
                    <input type="date" name="passport_expiration_date" class="rounded-lg"
                        value="{{ old('passport_expiration_date', optional($employee->passport_expiration_date)->format('Y-m-d')) }}">
                </label>

                <label class="form-create-label">BSN
                    <input type="text" name="bsn" required class="rounded-lg"
                        value="{{ old('bsn', $employee->bsn) }}">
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
                    <input type="text" name="iban" required class="rounded-lg"
                        value="{{ old('iban', $employee->iban) }}">
                </label>

                <label class="form-create-label">Bank account name
                    <input type="text" name="bank_account_name" class="rounded-lg"
                        value="{{ old('bank_account_name', $employee->bank_account_name) }}">
                </label>
            </div>

            <div class="contact-form">
                <button type="button" @click="contacts.push({ type: '', contact: '' })"
                    class="button button-edit">Add contact</button>
                <template x-for="(contact, index) in contacts" :key="index">
                    <div style="margin-bottom: 0.5rem;display:flex;gap:5px;">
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
            class="button bg-green-600 hover:bg-green-700 text-white font-semibold ml-auto">Submit</button>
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