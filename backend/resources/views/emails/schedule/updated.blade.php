<h2>Hello {{ $employee->name }}</h2>

<h3>Your work schedule for 
    {{ \Carbon\Carbon::parse($date)->format('F j, Y') }} has been updated.
</h3>

<p>New working hours:</p>

<p>{{ $start }} – {{ $end }}  
<p>Total: {{ $hours }} hours</p>
