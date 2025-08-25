
        <label class="form-create-label">First Name
            <input type="text" name="first_name"
            value="{{ old('first_name', $employee->first_name) }}">
        </label>

        <label class="form-create-label"> Last Name
            <input type="text" name="last_name"
            value="{{ old('last_name', $employee->last_name) }}">
        </label>

        <label class="form-create-label">Birth Date
            <input type="date" name="date_of_birth"
            value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}">
        </label>

        <label class="form-create-label">Place of birth
            <input type="text" name="place_of_birth"
            value="{{ old('place_of_birth', $employee->place_of_birth) }}"
            >

        <label class="form-create-label">Sex
        <select name="sex">
            <option value="M">M</option>
            <option value="F">F</option>
        </select>
        </label>

        <label class="form-create-label">Hiring Date
            <input type="date" name="hiring_date" value="{{ old('hiring_date', optional($employee->hiring_date)->format('Y-m-d')) }}">
        </label>

        <label>
        <input type="checkbox" name="is_permanent" value="1" {{ old('is_permanent') ? 'checked' : '' }}>
        Is permanent
        </label>

         <label class="form-create-label">Contract end date
            <input type="date" name="contract_end_date" value="{{ old('contract_end_date', optional($employee->contract_end_date)->format('Y-m-d')) }}">
        </label>
        
        <label class="form-create-label">Hours per week
            <input type="number" name="hours_per_week"
            value="{{ old('hours_per_week', $employee->hours_per_week) }}"
            >
        </label>

        <label class="form-create-label">Passport №
            <input type="text" name="passport_number"
            value="{{ old('passport_number', $employee->passport_number) }}">
        </label>

        <label class="form-create-label"> Passport expiration date
            <input type="date" name="passport_expiration_date"
            value="{{ old('passport_expiration_date', optional($employee->passport_expiration_date)->format('Y-m-d')) }}">
        </label>

        <label class="form-create-label">BSN
            <input type="text" name="bsn"
            value="{{ old('bsn', $employee->bsn) }}">
        </label>

        <label for="city-input">City</label>
        <input type="text" id="city-input" name="city_name" autocomplete="off"
        value="{{ old('city_name', optional($employee->city)->name) }}">
        <input type="hidden" id="city-id" name="city_id" value="{{ old('city_id', $employee->city_id ?? '') }}">
        <div id="city-suggestions-container"></div>

        <label class="form-create-label">Postcode
            <input type="text" name="postcode"
            value="{{ old('postcode', $employee->postcode) }}">
        </label>

        <label class="form-create-label">Street №
            <input type="text" name="street"
            value="{{ old('street', $employee->street) }}">
        </label>

        <label class="form-create-label">IBAN
            <input type="text" name="iban"
            value="{{ old('iban', $employee->iban) }}">
        </label>

        <label class="form-create-label">NAME
            <input type="text" name="name"
            value="{{ old('name', $employee->name) }}">
        </label>

        <button type="submit">Submit</button>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('city-input');
    const hiddenId = document.getElementById('city-id');
    const suggestionsContainer = document.getElementById('city-suggestions-container');

    const fetchCities = (query) => {
        if (query.length < 2) {
            suggestionsContainer.innerHTML = '';
            return;
        }

        fetch(`/cities/search?query=${encodeURIComponent(query)}`)
            .then(response => response.json())
            .then(cities => {
                let html = '<ul>';
                cities.forEach(city => {
                    html += `<li data-id="${city.id}">${city.name}</li>`;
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
        const query = input.value.trim();

        if (query.length > 0 && hiddenId.value === '') {

            const formData = new FormData();
            formData.append('name', query);
            formData.append('_token', '{{ csrf_token() }}');

            fetch('/cities/store', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(city => {

                hiddenId.value = city.id;
            });
        }
    });
});
</script>