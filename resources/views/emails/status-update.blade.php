<!DOCTYPE html>
<html>
<head>
    <title>Ticket Status Update</title>
</head>
<body>
    <h2>Ticket Status Updated</h2>

    <p><strong>Ticket #{{ $mailData['ticket_number'] }}</strong></p>
    <p><strong>Title:</strong> {{ $mailData['ticket_title'] }}</p>

    <p><strong>Status Changed:</strong></p>
    <p>{{ $mailData['old_status'] }} → {{ $mailData['new_status'] }}</p>

    <p><strong>Updated by:</strong> {{ $mailData['updated_by'] }}</p>

    <hr>

    <p><strong>Ticket Description:</strong></p>
    <p>{{ $mailData['ticket_content'] }}</p>
</body>
</html>
