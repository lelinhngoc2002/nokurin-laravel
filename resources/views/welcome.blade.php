<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Welcome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: linear-gradient(135deg, #f8fafc 0%, #e0e7ff 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Arial, sans-serif;
        }
        .container {
            background: #fff;
            padding: 40px 32px;
            border-radius: 16px;
            box-shadow: 0 8px 32px rgba(60, 72, 88, 0.12);
            text-align: center;
        }
        h1 {
            margin-bottom: 24px;
            font-size: 2rem;
            color: #4f46e5;
            font-weight: 700;
            letter-spacing: 1px;
        }
        .btn {
            display: inline-block;
            margin: 0 12px;
            padding: 12px 32px;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background 0.2s, color 0.2s;
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.08);
        }
        .btn-login {
            background: #4f46e5;
            color: #fff;
        }
        .btn-login:hover {
            background: #312e81;
        }
        .btn-register {
            background: #f59e42;
            color: #fff;
        }
        .btn-register:hover {
            background: #ea580c;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Welcome to Noku Laravel</h1>
        @if (Route::has('login'))
            <a href="{{ route('login') }}" class="btn btn-login">Login</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="btn btn-register">Register</a>
            @endif
        @endif
    </div>
</body>
</html>
