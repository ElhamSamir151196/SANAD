<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Sanad Contact Message</title>
</head>
<body>
    <image src="{{ asset('images/sanad_logo.png') }}" alt="Sanad Logo" style="width:150px;margin-bottom:20px;">
            <h1>New Contact Message</h1>

    <p><strong>Name:</strong> {{ $senderName }}</p>
    <p><strong>Email:</strong> {{ $senderEmail }}</p>
    <p><strong>Subject:</strong> {{ $mailSubject }}</p>
    <p><strong>Message:</strong></p>
    <p>{{ $messageBody }}</p>
</body>
</html>