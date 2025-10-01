{{-- Відправка листа користувачу коли статус його відпустки змінено --}}

<h2>The status of your vacation request has been changed</h2>

<p>{{ $vacation->employee->getFullNameAttribute() }}, Your vacation request from
    <strong>{{ $vacation->start_date->format('d.m.Y') }}</strong> -
    <strong>{{ $vacation->end_date->format('d.m.Y') }}</strong> has been given a new status.
</p>

@if ($vacation->status === 'confirmed')
    <p style="font-size: 18px; font-weight: bold; color: #27ae60;">Confirmed</p>
@elseif($vacation->status === 'requested')
    <p style="font-size: 18px; font-weight: bold; color: #f1c40f;">Requested</p>
@elseif($vacation->status === 'declined')
    <p style="font-size: 18px; font-weight: bold; color: #e74c3c;">Declined</p>
@endif


<p>If you have any questions, please contact your manager for clarification.</p>

<p>You can check the latest updates here: <a href="https://mijn.borscht.nl" target="_blank">Visit the site</a></p>