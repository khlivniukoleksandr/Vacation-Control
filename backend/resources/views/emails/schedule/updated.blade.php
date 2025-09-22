<h2>Hello {{ $employee->getFullNameAttribute() }}!</h2>

<p>Your work schedule for 
    <strong>{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</strong> has been updated.
</p>

<p>New working hours:</p>

<p>{{ $start->format('H:i') }} – {{ $end->format('H:i') }}  
<p><strong>Total:</strong> {{ $hours }} hours</p>
