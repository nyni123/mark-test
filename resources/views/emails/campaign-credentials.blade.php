<!DOCTYPE html>
<html>
<head>
    <title>Campaign Account Credentials</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .credentials {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
            border: 1px solid #ddd;
        }
        .important {
            color: #dc3545;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2>Welcome to {{ config('app.name') }}</h2>
    
    <p>Hello {{ $user->name }},</p>
    
    <p>Your campaign account has been created successfully. Here are your login credentials:</p>
    
    <div class="credentials">
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Password:</strong> {{ $password }}</p>
    </div>

    <p class="important">Please change your password after your first login.</p>
    
    <p>If you have any questions, please contact the campaign administrator.</p>
    
    <p>Best regards,<br>{{ config('app.name') }} Team</p>
</body>
</html> 