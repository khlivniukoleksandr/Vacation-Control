{{-- Відправка листа користувачу про створення його облікового запису --}}

<h2>Your employee account has been created</h2>
<hr>

<h3>Your login details</h3>
<p><strong>Email: </strong>{{$employee->user->email}}</p>
<p><strong>Password: </strong>{{ $rawPassword }}</p>

<p><strong>Change your password in the settings!</strong></p>

<a href="https://mijn.borscht.nl" target="_blank">Log in</a>