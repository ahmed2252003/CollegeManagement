<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') | College Management</title>

    <!-- Bootstrap 5.3.9 -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX"
        crossorigin="anonymous"
    >

    <style>
        :root {
            --sidebar: #17243b;
            --primary: #4361ee;
            --background: #f4f6fb;
            --muted: #8590a5;
            --text: #26344a;
        }

        * {
            box-sizing: border-box;
        }


        /* Topbar actions */

        .topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .btn-signout {
            border: none;
            background: #eaf0ff;
            color: #4361ee;
            padding: 10px 16px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-signout:hover {
            background: #4361ee;
            color: white;
        }

        @media (max-width: 767px) {
            .topbar-actions {
                gap: 7px;
            }

            .btn-signout {
                padding: 9px 11px;
            }

            .topbar-date {
                padding: 9px;
                font-size: 10px;
            }
        }


        body {
            margin: 0;
            background: var(--background);
            color: var(--text);
            font-family: Arial, Helvetica, sans-serif;
        }

        .app-shell {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */

        .sidebar {
            width: 255px;
            flex-shrink: 0;
            background: var(--sidebar);
            color: white;
            padding: 27px 18px;
            display: flex;
            flex-direction: column;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            margin-bottom: 42px;
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            border-radius: 13px;
            background: var(--primary);
            display: grid;
            place-items: center;
            font-weight: bold;
            font-size: 16px;
        }

        .brand-name {
            font-weight: bold;
            font-size: 16px;
        }

        .brand-subtitle {
            color: #aab5c8;
            font-size: 11px;
        }

        .nav-heading {
            font-size: 10px;
            letter-spacing: 1.5px;
            color: #8593a9;
            margin: 19px 10px 12px;
            font-weight: bold;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 13px;
            color: #bdc8d9;
            text-decoration: none;
            border-radius: 9px;
            margin-bottom: 5px;
            font-size: 13px;
        }

        .sidebar-link.active {
            color: white;
            background: #354d79;
        }

        .sidebar-link .nav-icon {
            font-size: 17px;
            width: 21px;
            text-align: center;
        }

        .sidebar-link.disabled {
            opacity: .55;
            cursor: default;
        }

        .coming-soon {
            margin-left: auto;
            font-size: 9px;
            background: #34435c;
            padding: 4px 6px;
            border-radius: 5px;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 20px;
            border-top: 1px solid #344158;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .admin-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: #4361ee;
            display: grid;
            place-items: center;
            font-weight: bold;
        }

        .admin-name {
            font-size: 12px;
            font-weight: bold;
        }

        .admin-role {
            font-size: 10px;
            color: #aab5c8;
        }

        /* Main area */

        .main-panel {
            flex: 1;
            min-width: 0;
            padding: 28px 35px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 36px;
        }

        .topbar-title {
            font-size: 13px;
            color: var(--muted);
        }

        .topbar-date {
            background: white;
            padding: 10px 15px;
            border-radius: 9px;
            font-size: 12px;
            border: 1px solid #e8ebf2;
        }

        .page-title {
            font-weight: 700;
            font-size: 25px;
            margin-bottom: 7px;
        }

        .page-description {
            color: var(--muted);
            font-size: 13px;
            margin-bottom: 28px;
        }

        /* Statistics */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            padding: 23px;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            box-shadow: 0 3px 15px rgba(30, 50, 80, .025);
        }

        .stat-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .stat-icon {
            width: 43px;
            height: 43px;
            border-radius: 12px;
            display: grid;
            place-items: center;
            font-size: 21px;
        }

        .icon-blue {
            background: #eaf0ff;
        }

        .icon-green {
            background: #e5f8ef;
        }

        .icon-purple {
            background: #f1eaff;
        }

        .icon-orange {
            background: #fff1e4;
        }

        .stat-label {
            color: var(--muted);
            font-size: 12px;
        }

        .stat-value {
            font-size: 29px;
            font-weight: bold;
            margin-top: 4px;
        }

        .stat-note {
            color: #9ba4b5;
            font-size: 10px;
            margin-top: 5px;
        }

        /* Dashboard content */

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.7fr) minmax(260px, 1fr);
            gap: 20px;
        }

        .panel-card {
            background: white;
            border-radius: 13px;
            border: 1px solid #edf0f5;
            padding: 22px;
            min-width: 0;
        }

        .panel-heading {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .panel-subtitle {
            color: var(--muted);
            font-size: 11px;
            margin-bottom: 22px;
        }

        .table {
            font-size: 12px;
            vertical-align: middle;
            margin-bottom: 0;
        }

        .table thead th {
            color: #8994a7;
            font-size: 10px;
            font-weight: 600;
            text-transform: uppercase;
            padding: 12px 10px;
            background: #f8f9fc;
            border-bottom: 0;
            white-space: nowrap;
        }

        .table tbody td {
            padding: 14px 10px;
            border-color: #f0f2f6;
        }

        .student-name {
            font-weight: bold;
            color: #34415a;
        }

        .student-email {
            color: #9aa3b3;
            font-size: 10px;
            margin-top: 3px;
        }

        .student-avatar {
            width: 33px;
            height: 33px;
            border-radius: 9px;
            background: #eaf0ff;
            color: #4361ee;
            display: grid;
            place-items: center;
            font-weight: bold;
            flex-shrink: 0;
        }

        .status-badge {
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: bold;
        }

        .status-active {
            color: #14804a;
            background: #e2f6eb;
        }

        .status-other {
            color: #69758b;
            background: #edf0f5;
        }

        /* Department progress */

        .department-item {
            margin-bottom: 23px;
        }

        .department-info {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
            font-size: 11px;
        }

        .department-count {
            color: var(--muted);
        }

        .progress {
            height: 7px;
            background: #eef1f7;
            border-radius: 20px;
        }

        .progress-bar {
            background: var(--primary);
            border-radius: 20px;
        }

        .notice {
            margin-top: 20px;
            background: #f3f6ff;
            border-radius: 10px;
            padding: 15px;
            color: #637398;
            font-size: 11px;
            line-height: 1.6;
        }

        /* Responsive */

        @media (max-width: 1100px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767px) {
            .app-shell {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 17px;
            }

            .brand {
                margin-bottom: 18px;
            }

            .nav-heading,
            .sidebar-footer {
                display: none;
            }

            .sidebar-nav {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 4px;
            }

            .main-panel {
                padding: 22px 16px;
            }

            .topbar {
                margin-bottom: 25px;
            }

            .stats-grid {
                gap: 10px;
            }

            .stat-card {
                padding: 15px;
            }

            .stat-value {
                font-size: 24px;
            }
        }

        @media (max-width: 380px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="app-shell">

    <!-- Sidebar -->
    <aside class="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <div class="brand-logo">CM</div>

            <div>
                <div class="brand-name">CollegeMS</div>
                <div class="brand-subtitle">Management System</div>
            </div>
        </a>


        <nav class="sidebar-nav">

            <div class="nav-heading">MAIN MENU</div>

            <a href="{{ route('dashboard') }}"
            class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span class="nav-icon">▦</span>
                Dashboard
            </a>

            <div class="nav-heading">ACADEMIC MANAGEMENT</div>

            <a href="{{ route('students.index') }}"
            class="sidebar-link {{ request()->routeIs('students.*') ? 'active' : '' }}">
                <span class="nav-icon">♟</span>
                Students
            </a>

            <a href="{{ route('departments.index') }}"
            class="sidebar-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                <span class="nav-icon">▤</span>
                Departments
            </a>

            <a href="{{ route('courses.index') }}"
            class="sidebar-link {{ request()->routeIs('courses.*') ? 'active' : '' }}">
                <span class="nav-icon">▣</span>
                Courses
            </a>

            <a href="{{ route('enrollments.index') }}"
            class="sidebar-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}">
                <span class="nav-icon">☷</span>
                Enrollments
            </a>

            <div class="nav-heading">REPORTING</div>

            <a href="{{ route('reports.index') }}"
            class="sidebar-link {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                <span class="nav-icon">▥</span>
                Reports &amp; Analytics
            </a>

        </nav>



        <div class="sidebar-footer">

            <div class="admin-avatar">
                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
            </div>

            <div>
                <div class="admin-name">
                    {{ auth()->user()->name }}
                </div>

                <div class="admin-role">
                    {{ auth()->user()->is_admin ? 'Administrator' : 'User' }}
                </div>
            </div>

        </div>


    </aside>

    <!-- Main content -->
    <main class="main-panel">

            <header class="topbar">
        <div class="topbar-title">
            College Management / @yield('title', 'Dashboard')
        </div>

        <!-- Wrapper for right-side elements -->
        <div class="topbar-actions">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-signout">
                    Sign out
                </button>
            </form>

            <div class="topbar-date">
                📅 {{ now()->format('d M Y') }}
            </div>
        </div>
    </header>

        @yield('content')

    </main>

</div>

<script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IE0hB0hGzo9y5Bp9mYanr8Bu"
    crossorigin="anonymous">
</script>

</body>
</html>
