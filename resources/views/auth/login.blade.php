<!DOCTYPE html>
<html>
<head>
    <title>Login | Placement System</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: Inter, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        }

        .title {
            text-align: center;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .subtitle {
            text-align: center;
            color: gray;
            font-size: 13px;
            margin-bottom: 25px;
        }

        label {
            font-size: 13px;
            color: #444;
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 14px;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            outline: none;
            transition: 0.2s;
        }

        input:focus {
            border-color: #000;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #000;
            color: white;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 5px;
        }

        button:hover {
            opacity: 0.9;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-top: -8px;
            margin-bottom: 10px;
        }

        .footer {
            margin-top: 18px;
            text-align: center;
            font-size: 13px;
            color: #666;
        }

        .footer a {
            display: block;
            margin-top: 10px;
            color: #555;
            text-decoration: none;
        }

        .footer a:hover {
            color: black;
        }

        .forgot {
            color: #dc2626 !important;
            font-weight: 600;
        }

        /* MOBILE OPTIMIZATION */
        @media (max-width: 480px) {
            .card {
                padding: 20px;
                border-radius: 12px;
            }

            .title {
                font-size: 20px;
            }

            input {
                padding: 11px;
            }

            button {
                padding: 11px;
            }
        }
    </style>
</head>

<body>

<div class="card">

    <div class="title">Placement Login</div>
    <div class="subtitle">Welcome back, sign in to continue</div>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <label>Email</label>
        <input type="email" name="email" required>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label>Password</label>
        <input type="password" name="password" required>

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Login</button>
    </form>

    <div class="footer">

        <a class="forgot" href="{{ route('quick.password.request') }}">
            Forgot your password?
        </a>

        <a href="{{ route('register') }}">
            New user? Create account
        </a>

    </div>

</div>

</body>
</html>