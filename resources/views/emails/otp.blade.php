<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: #fff; border-radius: 8px; padding: 30px; max-width: 500px; margin: auto; }
        .otp { font-size: 36px; font-weight: bold; color: #1a1a2e; letter-spacing: 8px; text-align: center; margin: 20px 0; }
        .footer { font-size: 12px; color: #999; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>🤝 Your Dealin Login OTP</h2>
        <p>Use the code below to complete your login. It expires in <strong>5 minutes</strong>.</p>
        <div class="otp">{{ $otp }}</div>
        <p class="footer">If you did not request this, please ignore this email.</p>
    </div>
</body>
</html>
