<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Email</title>
</head>
<body>
    <h1>Hello {{ $mailData['ticket_reporter'] }}</h1>
    <p>Title: {{ $mailData['ticket_title'] }}</p>
    <p>Content: {{ $mailData['ticket_content'] }}</p>
    <p>Ticket ID: {{ $mailData['ticket_number'] }}</p>
</body>
</html>
