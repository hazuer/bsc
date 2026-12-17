<!DOCTYPE html>
<html lang="en">
<body style="font-family: Arial, sans-serif; color: #333; line-height: 1.5;">
    <h2 style="color: #0D2C54;">New website message</h2>
    <p>
        <strong>Name:</strong> {{ $contact->name }}<br>
        <strong>Email:</strong> {{ $contact->email }}<br>
        <strong>Phone:</strong> {{ $contact->phone }}<br>
        <strong>Service:</strong> {{ $contact->service }}
    </p>
    <p>{!! nl2br(e($contact->message)) !!}</p>
</body>
</html>
