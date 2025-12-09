<!DOCTYPE html>
<html>
<head>
<style>
        body {
            background: #f4f6fb;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 420px;
            margin: 40px auto;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            padding: 40px 32px 32px 32px;
        }
        .logo {
            margin-bottom: 18px;
        }
        .logo img {
            width: 140px;
        }
        .heading {
            font-size: 22px;
            font-weight: 700;
            color: #222;
            margin-bottom: 24px;
        }
        .content {
            font-size: 16px;
            color: #333;
            margin-bottom: 28px;
        }
        .deliverable-name {
            font-weight: 600;
            color: #1a73e8;
            font-size: 16px;
        }
        .button {
            display: inline-block;
            padding: 12px 28px;
            background-color: #1a73e8;
            color: #fff !important;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 32px;
            margin-top: 8px;
        }
        .footer {
            color: #888;
            font-size: 15px;
            margin-top: 24px;
            text-align: left;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="logo">
            <img src="{{ asset('assets/img/logo/creatorpilot.png') }}" alt="CreatorPilot" style="background:#fff; border-radius:6px;" width="140">
        </div>
        <div class="heading">New Deliverable Assignment</div>
    <div class="content">
        <p>Hi {{ ucfirst($name) }},</p>
        
        <p>You have been assigned a new deliverable: <span class="deliverable-name">{{ $deliverableName }}</span></p>
        
        <p>Please review this assignment and begin working on it at your earliest convenience.</p>
        
        <a href="{{ url('/creator/dashboard') }}" class="button">View Deliverable</a>
        
        <p>If you have any questions, please don't hesitate to reach out to your campaign manager.</p>
        
        <div class="footer">
            <p>Best regards,<br>
            The {{ config('app.name') }} Team</p>
        </div>
    </div>
    </div>
</body>
</html>
