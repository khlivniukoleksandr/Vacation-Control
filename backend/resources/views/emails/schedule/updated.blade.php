{{-- Відправка листа тому користувачу коли тиждень isPublished() та значення певного дня змінилось --}}

<h2>Hello {{ $employee->getFullNameAttribute() }}!</h2>

<p>Your work schedule for 
    <strong>{{ \Carbon\Carbon::parse($date)->format('F j, Y') }}</strong> has been updated.
</p>

<p>New working hours:</p>

<p>{{ $start->format('H:i') }} – {{ $end->format('H:i') }}  
<p><strong>Total:</strong> {{ $hours }} hours</p>

<hr style="border: 0; border-top: 1px solid #ccc; margin: 20px 0;">

{{-- Відправка повного графіку на той тиждень де було зменено значення --}}
<h3>Full Work Schedule for the Week:</h3>

<table style="width: 100%; border-collapse: collapse; margin-top: 10px;">
    <thead>
        <tr style="background-color: #f3f4f6; text-align: left;">
            <th style="padding: 8px; border: 1px solid #e5e7eb;">Day</th>
            <th style="padding: 8px; border: 1px solid #e5e7eb;">Hours</th>
            <th style="padding: 8px; border: 1px solid #e5e7eb;">Total</th>
        </tr>
    </thead>
    <tbody>
        @php
            
            $startOfWeek = \Carbon\Carbon::parse($date)->startOfWeek(\Carbon\Carbon::MONDAY);
            $weeklyData = [];
            $updatedDateString = \Carbon\Carbon::parse($date)->toDateString();

            for ($i = 0; $i < 7; $i++) {
                $dayDate = $startOfWeek->clone()->addDays($i);
                $weeklyData[$dayDate->toDateString()] = [
                    'day' => $dayDate->format('D, M j'),
                    'start' => null,
                    'end' => null,
                    'hours' => '0h',
                    'is_updated' => false,
                ];
            }

            foreach ($weeklySchedules as $scheduleItem) {
                $dateString = $scheduleItem->date;
                if (isset($weeklyData[$dateString])) {
                    $weeklyData[$dateString]['start'] = $scheduleItem->start_time ? \Carbon\Carbon::parse($scheduleItem->start_time)->format('H:i') : null;
                    $weeklyData[$dateString]['end'] = $scheduleItem->end_time ? \Carbon\Carbon::parse($scheduleItem->end_time)->format('H:i') : null;
                    $weeklyData[$dateString]['hours'] = number_format($scheduleItem->total_hours ?? 0, 1) . 'h';

                    if ($dateString === $updatedDateString) {
                        $weeklyData[$dateString]['is_updated'] = true;
                    }
                }
            }
        @endphp

        @foreach ($weeklyData as $dayData)
            <tr style="background-color: {{ $dayData['is_updated'] ? '#fffbe6' : '#ffffff' }};">
                <td style="padding: 8px; border: 1px solid #e5e7eb; font-weight: {{ $dayData['is_updated'] ? 'bold' : 'normal' }};">
                    {{ $dayData['day'] }}
                </td>
                <td style="padding: 8px; border: 1px solid #e5e7eb;">
                    @if($dayData['start'])
                        {{ $dayData['start'] }} – {{ $dayData['end'] }}
                    @else
                        —
                    @endif
                </td>
                <td style="padding: 8px; border: 1px solid #e5e7eb;">
                    <strong style="color: {{ $dayData['hours'] !== '0.0h' ? '#1e40af' : '#6b7280' }};">{{ $dayData['hours'] }}</strong>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

<p>You can check the latest updates here: <a href="https://mijn.borscht.nl" target="_blank">Visit the site</a></p>