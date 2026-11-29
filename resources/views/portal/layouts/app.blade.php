<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Portal') | CollegeMS</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>
        body {
            background: #f4f6fb;
            color: #26344a;
            font-family: Arial, Helvetica, sans-serif;
        }

        .portal-header {
            background: #17243b;
            color: white;
            padding: 18px 30px;
        }

        .portal-header a {
            color: #bdc8d9;
            text-decoration: none;
            margin-right: 20px;
            font-size: 13px;
        }

        .portal-header a:hover {
            color: white;
        }

        .portal-content {
            max-width: 1100px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .panel-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 13px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .page-title {
            font-size: 25px;
            font-weight: bold;
        }

        .stat-card {
            background: white;
            border: 1px solid #edf0f5;
            border-radius: 13px;
            padding: 22px;
        }

        .stat-value {
            font-size: 30px;
            font-weight: bold;
            color: #4361ee;
        }
    </style>
</head>

<body>

<header class="portal-header">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">

        <div>
            <strong>CollegeMS</strong>
            <span class="small text-white-50 ms-2">Student Portal</span>
        </div>

        <nav class="d-flex flex-wrap align-items-center">
            <a href="{{ route('portal.dashboard') }}">Dashboard</a>
            <a href="{{ route('portal.courses') }}">My Courses</a>
            <a href="{{ route('portal.profile.edit') }}">My Profile</a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-sm btn-outline-light" type="submit">
                    Sign out
                </button>
            </form>
        </nav>

    </div>
</header>

<main class="portal-content">
    @yield('content')
</main>

</body>
</html>