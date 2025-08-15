<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <h2>Create new employee</h2>

    <a href="{{route('employees.index')}}"></a>
    <form action="{{route('employees.store')}}" method="POST" class="form-create">
        @csrf
        <label class="form-create-label">First Name
            <input type="text" name="first_name">
        </label>

        <label class="form-create-label"> Last Name
            <input type="text" name="last_name">
        </label>

        <label class="form-create-label">Birth Date
            <input type="date" name="date_of_birth">
        </label>

        <label class="form-create-label">Sex
        <select name="sex">
            <option value="M">M</option>
            <option value="F">F</option>
        </select>
        </label>

        <label class="form-create-label">Hours per week
            <input type="text" name="hours_per_week">
        </label>

        <label class="form-create-label">Passport №
            <input type="text" name="passport_number">
        </label>

        <label class="form-create-label"> Passport expiration date
            <input type="date" name="passport_expiration_date">
        </label>

        <label class="form-create-label">BSN
            <input type="text" name="bsn">
        </label>

        <label class="form-create-label">City ID
            <input type="text" name="city_id">
        </label>

        <label class="form-create-label">Postcode
            <input type="text" name="postcode">
        </label>

        <label class="form-create-label">Street №
            <input type="text" name="street">
        </label>

        <label class="form-create-label">IBAN
            <input type="text" name="iban">
        </label>

        <label class="form-create-label">NAME
            <input type="text" name="name">
        </label>

        <button type="submit">Submit</button>

    </form>
</body>
</html>