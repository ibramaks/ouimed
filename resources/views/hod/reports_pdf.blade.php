<h2>Appointments Report ({{ $from->toDateString() }} - {{ $to->toDateString() }})</h2>
<table border="1" cellpadding="5" cellspacing="0" width="100%">
    <thead>
        <tr>
            <th>Student</th>
            <th>Nurse</th>
            <th>Date & Time</th>
            <th>Status</th>
            <th>Notes</th>
        </tr>
    </thead>
    <tbody>
        @foreach($appointments as $appt)
        <tr>
            <td>{{ $appt->student->name }}</td>
            <td>{{ $appt->nurse->name }}</td>
            <td>{{ $appt->scheduled_at->format('Y-m-d H:i') }}</td>
            <td>{{ ucfirst($appt->status) }}</td>
            <td>{{ $appt->notes }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
