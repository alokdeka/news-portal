<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $subjectLine }}</title>
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #f8fafc; margin: 0; padding: 40px 0; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
        .header { background-color: #0f172a; padding: 24px; text-align: center; color: #ffffff; font-size: 20px; font-weight: bold; }
        .content { padding: 32px; color: #334155; line-height: 1.6; font-size: 16px; }
        .footer { padding: 24px; text-align: center; font-size: 12px; color: #94a3b8; background: #f1f5f9; }
        a { color: #3b82f6; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            News Portal Update
        </div>
        <div class="content">
            {!! $bodyContent !!}
        </div>
        <div class="footer">
            You are receiving this email because you subscribed to our newsletter.<br>
            © {{ date('Y') }} News Portal. All rights reserved.
        </div>
    </div>
</body>
</html>
