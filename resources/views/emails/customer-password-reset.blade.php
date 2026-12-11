<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Password Reset</title>
</head>

<body style="margin:0; padding:30px; background:#f4f4f4; font-family:Arial,sans-serif;">

    <div style="max-width:550px; margin:auto; background:#ffffff;
                padding:30px; border-radius:10px;">

        <h2 style="color:#2563eb; text-align:center;">
            Password Reset Request
        </h2>

        <p>Hello {{ $customer->name ?? 'Customer' }},</p>

        <p>
            We received a request to reset your customer account password.
            Use the verification token below to continue.
        </p>

        <div style="background:#f1f5f9; padding:20px;
                    text-align:center; border-radius:8px;">

            <h1 style="letter-spacing:8px; color:#2563eb;">
                {{ $token }}
            </h1>

        </div>

        <p>
            This token will expire in <strong>15 minutes</strong>.
        </p>

        <p>
            If you did not request a password reset, you can safely ignore
            this email.
        </p>

        <hr>

        <p style="font-size:12px; color:#888; text-align:center;">
            © {{ date('Y') }} Your Application. All rights reserved.
        </p>

    </div>

</body>
</html>