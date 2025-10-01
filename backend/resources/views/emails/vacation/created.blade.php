{{-- Відправка листа адмінам коли користувач створив запит на відпустку --}}

<p><strong>{{ $vacation->employee->getFullNameAttribute() }} submitted a request for leave.</strong></p>
<p><strong>Start date:</strong> {{ $vacation->start_date->format('d.m.Y') }}</p>
<p><strong>End date:</strong> {{ $vacation->end_date->format('d.m.Y') }}</p>
<p><strong>Total:</strong> {{ $vacation->start_date->diffInDays($vacation->end_date) + 1 }}</p>
<p><strong>Comment:</strong> {{ $vacation->comment }}</p>


<a href="{{ url('/admin/employees/' . $vacation->employee->id) }}" style="color: #1a73e8;text-decoration:underline;">
    Go to profile
</a>
