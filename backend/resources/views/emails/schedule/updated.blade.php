<h2>Hello {{ $employee->user->name }}</h2>

<h3>Your work schedule for 
    {{ \Carbon\Carbon::parse($date)->format('F j, Y') }} has been updated.
</h3>

<p>New working hours:</p>

<p>{{ $start->format('H:i') }} – {{ $end->format('H:i') }}  
<p><strong>Total:</strong> {{ $hours }} hours</p>
