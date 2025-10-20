<!DOCTYPE html>
<html>
<head>
    <title>OTP Verification</title>
    <style>
        .container { max-width: 600px; margin: 0 auto; padding: 20px; font-family: Arial, sans-serif; }
        .otp-code { font-size: 32px; font-weight: bold; color: #2563eb; text-align: center; margin: 20px 0; 
                   padding: 10px; background-color: #f3f4f6; border-radius: 5px; letter-spacing: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Your OTP Verification Code</h2>
        <p>Hello,</p>
        
        <p>Your One-Time Password (OTP) for 
            @if($purpose === 'registration')
                <strong>registration</strong>
            @else
                <strong>login</strong>
            @endif
            is:
        </p>
        
        <div class="otp-code">{{ $otp }}</div>
        
        <p>This OTP is valid for 10 minutes. Please do not share this code with anyone.</p>
        
        <p>If you didn't request this OTP, please ignore this email.</p>
        
        <br>
        <p>Thank you,<br>{{ config('app.name') }}</p>
    </div>
</body>
</html>