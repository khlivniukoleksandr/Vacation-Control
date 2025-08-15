<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Employees</title>
</head>
<body>
    <header></header>
    <main>
        <h1>List of Employees <a href="{{route('employees.create')}}">+</a> </h1>
        @if ($employees->isNotEmpty())
            <ul>
            @foreach ($employees as $employee)
            <li>
            <p>{{ $employee->id }}</p>
            <a href="{{route('employees.show')}}">
            <p>{{ $employee->full_name }}</p>
            </a>
            <p>{{ $employee->date_of_birth}}</p>
            <p>{{ $employee->passport_expiration_date}}</p>

           </li>
            @endforeach
        </ul>
        @else 
            <h2>No employees</h2>
        @endif
    </main>

    <footer></footer>
</body>
</html>