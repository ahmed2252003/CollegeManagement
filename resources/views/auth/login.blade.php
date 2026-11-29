<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h1>Sign in to CollegeMS</h1>
    <p class="intro">
        Authorized administrators and active students can sign in to access their college accounts.
    </p>
    <style>
        :root {
            --navy: #17243b;
            --primary: #4361ee;
            --muted: #78859a;
            --border: #e5eaf2;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 24px;
            color: #26344a;
            background: radial-gradient(circle at top left, #e8eeff 0, transparent 38%),
                        radial-gradient(circle at bottom right, #e7f7f1 0, transparent 34%),
                        #f4f6fb;
            font-family: Arial, Helvetica, sans-serif;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            padding: 38px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            box-shadow: 0 18px 55px rgba(28, 46, 79, .09);
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 30px;
        }
        .brand-logo {
            display: grid;
            place-items: center;
            width: 46px;
            height: 46px;
            border-radius: 13px;
            color: #fff;
            background: var(--primary);
            font-size: 16px;
            font-weight: 800;
        }
        .brand-name { color: var(--navy); font-weight: 800; font-size: 16px; }
        .brand-subtitle { margin-top: 3px; color: var(--muted); font-size: 11px; }
        h1 { margin: 0 0 8px; color: var(--navy); font-size: 25px; }
        .intro { margin: 0 0 27px; color: var(--muted); font-size: 13px; line-height: 1.6; }
        label { display: block; margin: 16px 0 7px; color: #35435a; font-size: 12px; font-weight: 700; }
        input[type="email"], input[type="password"] {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            border: 1px solid var(--border);
            border-radius: 9px;
            outline: none;
            color: #26344a;
            background: #fff;
            font-size: 14px;
        }
        input:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(67, 97, 238, .11); }
        .remember { display: flex; align-items: center; gap: 8px; margin: 17px 0 20px; color: var(--muted); font-size: 12px; }
        .remember label { margin: 0; font-weight: 400; }
        .remember input { accent-color: var(--primary); }
        button {
            width: 100%;
            height: 47px;
            border: 0;
            border-radius: 9px;
            color: #fff;
            background: var(--primary);
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        button:hover { background: #3452db; }
        .error {
            margin-top: 7px;
            color: #b42318;
            font-size: 11px;
        }
        .alert {
            margin: 0 0 15px;
            padding: 11px 13px;
            border-radius: 8px;
            color: #17633b;
            background: #e9f8ef;
            font-size: 12px;
        }
        .security-note {
            margin: 22px 0 0;
            padding-top: 18px;
            border-top: 1px solid #eef1f5;
            color: var(--muted);
            text-align: center;
            font-size: 11px;
            line-height: 1.6;
        }
        @media (max-width: 480px) { .login-card { padding: 27px 22px; } }
    </style>
</head>
<body>
    <main class="login-card">
        <div class="brand">
            <div class="brand-logo">CM</div>
            <div>
                <div class="brand-name">CollegeMS</div>
                <div class="brand-subtitle">College Management System</div>
            </div>
        </div>

        <h1>Administrator sign in</h1>
        <p class="intro">Sign in to manage students, departments, courses, and enrollments.</p>

        @if (session('status'))
            <div class="alert">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <label for="email">Email address</label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="password">Password</label>
            <input
                id="password"
                type="password"
                name="password"
                autocomplete="current-password"
                required
            >
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="remember">
                <input id="remember" type="checkbox" name="remember" value="1">
                <label for="remember">Remember me</label>
            </div>

            <button type="submit">Sign in</button>
        </form>

        <p class="security-note">
            Access is limited to authorized administrators and active students.<br>
            Student accounts are created by the system administrator.
        </p>
    </main>
</body>
</html>
