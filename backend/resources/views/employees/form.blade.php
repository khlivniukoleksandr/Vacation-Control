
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

        <label class="form-create-label">Hours per week
            <input type="text" name="hours_per_week"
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

        <label class="form-create-label">City ID
            <input type="text" name="city_id"
            value="{{ old('city_id', $employee->city_id) }}">
        </label>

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
