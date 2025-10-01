{{-- Відправка листа з графіком на певний тиждень кожному користувачу про свій графік коли кнопка Published --}}

<h2>Hello {{ $employee->getFullNameAttribute() }}!</h2>

<p>Your new work schedule has been published.</p>

<table style="width:100%; border-collapse: collapse;">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th style="padding: 8px; border: 1px solid #ddd;">Date</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Start of work</th>
            <th style="padding: 8px; border: 1px solid #ddd;">End of work</th>
            <th style="padding: 8px; border: 1px solid #ddd;">Hours</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($schedules as $schedule)
            <tr>
                <td style="padding: 8px; border: 1px solid #ddd;">
                    {{ \Carbon\Carbon::parse($schedule->date)->translatedFormat('l, d.m.Y') }}
                </td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $schedule->start_time->format('H:i') }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $schedule->end_time->format('H:i') }}</td>
                <td style="padding: 8px; border: 1px solid #ddd;">{{ $schedule->total_hours }}</td>
            </tr>
        @endforeach
    </tbody>
</table>


<p>You can check the latest updates here: <a href="https://mijn.borscht.nl" target="_blank">Visit the site</a></p>