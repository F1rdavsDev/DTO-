<!-- resources/views/email/send.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Email Verification</title>
</head>
<body>
    <h2>Assalomu Aleykum, {{ $name }}!</h2>

    <p>Siz ro'yxatdan o'tganingiz uchun rahmat.</p>

    <p>Iltimos,havolani bosib email manzilingizni tasdiqlang:</p>

    <p>
        <a href="{{ $link }}" style="display: inline-block; padding: 10px 20px; background-color: #fd3205ff; color: white; text-decoration: none; border-radius: 9px;">
            Emailni tasdiqlash
        </a>
    </p>

    <p>Agar siz ro'yxatdan o'tmagan bo'lsangiz, bu xatni e'tiborsiz qoldiring.</p>

    <br>
    <p>Hurmat bilan,</p>
    <p><strong>Bizning Jamoa</strong></p>
</body>
</html>
