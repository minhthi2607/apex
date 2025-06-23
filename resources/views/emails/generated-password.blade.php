<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Your Account Details</title>
</head>

<body>
    <h2>Hello {{ $user->first_name }},</h2>

    <p>Your account has been created successfully. Below are your login details:</p>

    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Password:</strong> {{ $rawPassword }}</p>

    <p>For security reasons, please log in and change your password as soon as possible.</p>

    <p>Thank you!</p>
</body>

</html>
