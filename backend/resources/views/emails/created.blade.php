<p>Employee {{ $vacation->employee->name }} submitted a request for leave.</p>
<p>Start date: {{ $vacation->start_date->format('d.m.Y') }}</p>
<p>End date: {{ $vacation->end_date->format('d.m.Y') }}</p>
<p>Comment: {{ $vacation->comment }}</p>


<p>You can cancel or confirm your vacation in your user profile.</p>