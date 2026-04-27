<!DOCTYPE html>
<html>
<head>
    <title>Your Account Credentials</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f4f7f6; padding: 20px;">
    <div style="max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
        <h2 style="color: #405189; margin-top: 0;">Welcome to Effinic!</h2>
        <p>Hello <strong>{{ $user->name }}</strong>,</p>
        <p>Your account has been successfully created. We are excited to have you on board as a <strong>{{ ucfirst($user->role) }}</strong>.</p>
        
        <div style="background-color: #f8faff; padding: 15px; border-radius: 6px; border-left: 4px solid #0ab39c; margin: 20px 0;">
            <p style="margin: 0 0 10px 0;"><strong>Here are your login credentials:</strong></p>
            <p style="margin: 5px 0;"><strong>Email:</strong> {{ $user->email }}</p>
            <p style="margin: 5px 0;"><strong>Password:</strong> {{ $plainPassword }}</p>
        </div>

        <p><em>Note: Your account is currently inactive by default. You will be able to log in once the manager activates your access.</em></p>

        <p>Please log in at: <a href="{{ url('/login') }}" style="color: #0ab39c;">{{ url('/login') }}</a></p>

        <p style="margin-top: 30px; color: #878a99; font-size: 13px;">
            Best Regards,<br>
            <strong>Effinic Management</strong>
        </p>
    </div>
</body>
</html>
