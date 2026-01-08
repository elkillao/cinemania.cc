<!-- resources/views/emails/password_reset.blade.php -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
</head>
<body>
    <h1>Password Reset Request</h1>
    <p>We received a request to reset your password. Click the link below to reset it:</p>
    <a href="{{ url(route('password.reset', ['token' => $token, 'email' => $email])) }}">Reset Password</a>
</body>
</html>
