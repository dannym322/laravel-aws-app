<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Open Tickets Reminder</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        .ticket {
            background-color: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .ticket-title {
            font-size: 18px;
            font-weight: bold;
            color: #dc3545;
            margin-bottom: 10px;
        }
        .ticket-detail {
            margin-bottom: 8px;
        }
        .ticket-detail strong {
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Hello {{ $user->name }},</h2>
        <p>You have {{ $tickets->count() }} open ticket{{ $tickets->count() !== 1 ? 's' : '' }} that require{{ $tickets->count() === 1 ? 's' : '' }} your attention.</p>
    </div>

    @foreach($tickets as $ticket)
        <div class="ticket">
            <div class="ticket-title">Ticket #{{ $ticket->id }}</div>

            <div class="ticket-detail">
                <strong>Subject:</strong> {{ $ticket->subject }}
            </div>

            <div class="ticket-detail">
                <strong>Content:</strong> {{ Str::limit($ticket->content, 200) }}
            </div>

            <div class="ticket-detail">
                <strong>Created:</strong> {{ $ticket->created_at }}
            </div>
        </div>
    @endforeach

</body>
</html>
