<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISS — @yield('title', 'Inspection Portal') | Inspection Surveillance Safety Technical</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/sts-logo.svg') }}?v=2">
    <link rel="stylesheet" href="{{ asset('css/sts.css') }}">
</head>
<body>
<div class="app-shell">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand" style="text-align: center;">
            <div style="margin-bottom: 8px;">
                <img src="{{ asset('images/sts-logo.svg') }}?v=2" alt="ISS — INSPECTION SURVEILLANCE SAFETY TECHNICAL Logo" style="height: 58px; width: auto; filter: drop-shadow(0 2px 6px rgba(0,0,0,0.25));">
            </div>
            <span class="brand-badge">ISS INSPECTION</span>
            <div class="brand-title" style="font-size: 11px; margin-top: 2px;">INSPECTION SURVEILLANCE SAFETY TECHNICAL</div>
        </div>

        <nav class="sidebar-nav">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <span>Dashboard</span>
            </a>
            <a href="{{ route('inspections.create') }}" class="nav-link {{ request()->routeIs('inspections.create') ? 'active' : '' }}">
                <span>+ New Inspection Form</span>
            </a>
            <a href="{{ route('inspections.index') }}" class="nav-link {{ request()->routeIs('inspections.index', 'inspections.show', 'inspections.edit') ? 'active' : '' }}">
                <span>Inspection Reports</span>
            </a>
            <a href="{{ route('company.profile') }}" class="nav-link {{ request()->routeIs('company.profile') ? 'active' : '' }}">
                <span>Company &amp; Services</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <div class="user-meta">
                <div class="user-name">{{ auth()->user()->name }}</div>
                <div class="user-role">{{ auth()->user()->role ?? 'Staff' }}</div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-logout">Sign Out</button>
            </form>
        </div>
    </aside>

    <!-- Main Area -->
    <div class="main-area">
        <header class="topbar">
            <h1>@yield('page-title', 'Dashboard')</h1>
            <div>
                <a href="{{ route('inspections.create') }}" class="btn btn-gold">+ Fill Inspection Form</a>
            </div>
        </header>

        <main class="content-wrap">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if(isset($errors) && $errors->any())
                <div class="alert alert-danger">
                    <ul style="padding-left: 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
