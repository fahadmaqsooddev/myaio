<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>OTP Verification</title>
</head>
<body>
    <p>Hello,</p>
    <p>Hey {{ $user_name }}! Your verification code is:</p>

    <h2 style="font-size:28px; letter-spacing:2px; margin:10px 0;">{{ $code }}</h2>

    <p>If you did not request this, please ignore the email.</p>

    <p>— {{ config('app.name') }}</p>
</body>
</html>
