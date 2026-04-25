<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UB TA Scheduling System</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ time() }}">
</head>
<body class="{{ Auth::check() && strtolower(Auth::user()->role) === 'admin' ? 'admin-portal' : 'user-portal' }}">

    <div class="dashboard-container">
        
        {{-- 1. SIDEBAR VISIBILITY --}}
       @php
   $isFullWidth = request()->routeIs('login') || 
               request()->routeIs('welcome') || 
               request()->routeIs('register') || // Added for the University of Botswana TA System registration
               request()->routeIs('password.change') || 
               request()->routeIs('user.availability.index') || 
               request()->routeIs('leave.create') || 
               request()->path() === '/';
@endphp

        @if(!$isFullWidth)
            <aside class="sidebar">
                <div class="sidebar-header">
                    <img src="{{ asset('images/ub_logo.png') }}" alt="UB Logo" class="sidebar-logo">
                </div>

                <nav class="side-nav">
                    @if(Auth::check())
                        @php 
                            // Clean up the role string completely
                            $userRole = strtolower(trim(Auth::user()->role)); 
                        @endphp

                        {{-- STRATEGY: Default to TA sidebar, Only show Admin if strictly matched --}}
                        @if($userRole === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Admin Dashboard</a>
                            <a href="{{ route('admin.leaves') }}" class="{{ request()->routeIs('admin.leaves') ? 'active' : '' }}">Manage Leaves</a>
                            <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Register Staff</a>
                        @else
                            <a href="{{ route('user.dashboard') }}" class="{{ request()->routeIs('user.dashboard') ? 'active' : '' }}">My Dashboard</a>
                            <a href="{{ route('user.availability.index') }}" class="{{ request()->routeIs('user.availability.index') ? 'active' : '' }}">ICT Availability</a>
                            <a href="{{ route('leave.create') }}" class="{{ request()->routeIs('leave.create') ? 'active' : '' }}">Request Leave</a>
                        @endif

                        <div class="logout-section">
                            <form action="{{ route('logout') }}" method="POST" id="logout-form">
                                @csrf
                                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout-link">Logout</a>
                            </form>
                        </div>
                    @endif
                </nav>
            </aside>
        @endif

        <main class="{{ $isFullWidth ? 'main-panel-full' : 'main-panel' }}">
            @if(session('status') || session('success'))
                <div class="alert-success">{{ session('status') ?? session('success') }}</div>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>