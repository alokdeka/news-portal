<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Your Password</title>
  <style>
    body { margin: 0; padding: 0; background: #f1f5f9; font-family: 'Inter', Arial, sans-serif; color: #1e293b; }
    .wrapper { max-width: 560px; margin: 40px auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
    .header { background: #0f172a; padding: 32px 40px; text-align: center; }
    .header h1 { margin: 0; color: #ffffff; font-size: 22px; font-weight: 700; letter-spacing: -0.5px; }
    .header p { margin: 4px 0 0; color: #94a3b8; font-size: 13px; }
    .body { padding: 40px; }
    .body p { margin: 0 0 20px; font-size: 15px; line-height: 1.7; color: #475569; }
    .body strong { color: #1e293b; }
    .btn-wrap { text-align: center; margin: 32px 0; }
    .btn { display: inline-block; padding: 14px 36px; background: #7c3aed; color: #ffffff !important; text-decoration: none; border-radius: 8px; font-size: 15px; font-weight: 600; letter-spacing: 0.2px; }
    .btn:hover { background: #6d28d9; }
    .url-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 12px 16px; margin: 20px 0; word-break: break-all; font-size: 12px; color: #64748b; }
    .footer { background: #f8fafc; border-top: 1px solid #e2e8f0; padding: 24px 40px; text-align: center; font-size: 12px; color: #94a3b8; }
    .footer a { color: #7c3aed; text-decoration: none; }
  </style>
</head>
<body>
  <div class="wrapper">
    <div class="header">
      <h1>{{ $appName }}</h1>
      <p>Password Reset Request</p>
    </div>

    <div class="body">
      <p>Hi <strong>{{ $name }}</strong>,</p>
      <p>We received a request to reset the password for your account. Click the button below to choose a new password:</p>

      <div class="btn-wrap">
        <a href="{{ $resetUrl }}" class="btn">Reset My Password</a>
      </div>

      <p style="font-size:13px; color:#94a3b8;">Button not working? Copy and paste this link into your browser:</p>
      <div class="url-box">{{ $resetUrl }}</div>

      <p>This link will expire in <strong>{{ $expiry }}</strong>. If you didn't request a password reset, you can safely ignore this email — your password will not change.</p>
    </div>

    <div class="footer">
      <p>© {{ date('Y') }} {{ $appName }}. All rights reserved.</p>
      <p>This is an automated email, please do not reply.</p>
    </div>
  </div>
</body>
</html>
