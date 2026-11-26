<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('page_title', 'Dashboard') — GymVerse</title>
    <link href="/site/css/bootstrap.min.css" rel="stylesheet">
    <link href="/site/lib/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/site/css/fonts.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        a {
            color: inherit;
            text-decoration: none;
            transition: color .2s;
        }
        a:hover {
            color: #e63946;
        }
        /* Autofill Styling */
        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus, 
        input:-webkit-autofill:active {
            -webkit-box-shadow: 0 0 0 1000px #0a0a12 inset !important;
            -webkit-text-fill-color: #fff !important;
            transition: background-color 5000s ease-in-out 0s;
        }
        body {
            font-family: 'Outfit', sans-serif;
            min-height: 100vh;
            background: #0a0a12;
            color: #fff;
            position: relative;
            overflow-x: hidden;
            padding-bottom: 60px;
        }
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(230,57,70,.15) 0%, transparent 70%);
            top: -100px; left: -100px; pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(244,162,97,.1) 0%, transparent 70%);
            bottom: -50px; right: -50px; pointer-events: none;
        }
        .navbar-gym {
            background: rgba(10,10,18,.9);
            border-bottom: 1px solid rgba(255,255,255,.05);
            backdrop-filter: blur(10px);
            padding: 16px 0;
            position: sticky; top: 0; z-index: 1000;
        }
        .navbar-gym .brand {
            font-family: 'Bebas Neue', sans-serif;
            font-size: 1.8rem;
            color: #fff;
            text-decoration: none;
            letter-spacing: 1px;
        }
        .navbar-gym .brand span { color: #e63946; }
        .btn-outline-red {
            border: 1px solid #e63946; color: #e63946; background: transparent;
            border-radius: 8px; padding: 7px 16px; font-size: .85rem; font-weight: 600;
            transition: all .2s; text-decoration: none;
        }
        .btn-outline-red:hover { background: #e63946; color: #fff; }
        .btn-red {
            background: linear-gradient(135deg, #e63946, #c1121f); border: none; color: #fff;
            border-radius: 8px; padding: 8px 16px; font-size: .85rem; font-weight: 600;
            transition: all .2s; text-decoration: none;
        }
        .btn-red:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(230,57,70,.3); color: #fff; }
        .navbar-gym .nav-username {
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        
        .profile-container { max-width: 1100px; margin-top: 40px; }
        
        .dashboard-header {
            background: rgba(255,255,255,.03);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px;
            padding: 30px;
            margin-bottom: 30px;
            backdrop-filter: blur(10px);
        }
        .dashboard-header h2 {
            color: #e63946 !important;
        }
        .user-avatar {
            width: 70px; height: 70px;
            background: linear-gradient(135deg, #e63946, #f4a261);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem; font-weight: 700; color: #fff;
        }
        
        .tab-menu {
            display: flex; gap: 10px; margin-bottom: 25px;
            border-bottom: 1px solid rgba(255,255,255,.1);
            padding-bottom: 10px;
            flex-wrap: wrap;
        }
        .tab-btn {
            background: transparent; border: none; color: rgba(255,255,255,.5);
            font-size: 1rem; font-weight: 600; padding: 8px 20px;
            cursor: pointer; position: relative; transition: all .2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }
        .tab-btn:hover { color: #fff; }
        .tab-btn.active { color: #e63946; }
        .tab-btn.active::after {
            content: ''; position: absolute; bottom: -11px; left: 0; width: 100%; height: 2px;
            background: #e63946;
        }
        
        .profile-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 16px;
            padding: 36px;
            backdrop-filter: blur(15px);
        }
        
        .metric-tile {
            background: rgba(255,255,255,.03);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            transition: all .2s;
        }
        .metric-tile:hover {
            transform: translateY(-2px); border-color: rgba(230,57,70,.3);
            background: rgba(255,255,255,.05);
        }
        .metric-icon { font-size: 1.5rem; color: #e63946; margin-bottom: 10px; }
        .metric-value { font-size: 1.3rem; font-weight: 700; margin-bottom: 2px; }
        .metric-label { font-size: .8rem; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: .5px; }
        
        .form-label { color: rgba(255,255,255,.75); font-size: .88rem; font-weight: 500; margin-bottom: 6px; }
        .form-control, .form-select {
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
            color: #fff; border-radius: 10px; padding: 11px 14px;
            font-family: 'Outfit', sans-serif;
        }
        .form-control:focus, .form-select:focus {
            background: rgba(255,255,255,.09); border-color: #e63946;
            box-shadow: 0 0 0 3px rgba(230,57,70,.2); color: #fff;
        }
        .form-control::placeholder { color: rgba(255,255,255,.25); }
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23ffffff' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 14px center;
            background-size: 16px 12px;
        }
        select option { background: #0a0a12; color: #fff; }
        
        .section-divider {
            border-bottom: 1px solid rgba(255,255,255,.08);
            margin: 30px 0;
        }
        .info-row {
            display: flex; justify-content: space-between;
            padding: 12px 0; border-bottom: 1px solid rgba(255,255,255,.05);
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: rgba(255,255,255,.5); }
        .info-val { font-weight: 500; }
        .btn-toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255,255,255,.4);
            padding: 0;
            cursor: pointer;
            z-index: 10;
            font-size: 1.1rem;
            transition: color .2s;
            display: flex;
            align-items: center;
        }
        .btn-toggle-password:hover {
            color: #e63946;
        }

        /* Stat cards */
        .stat-card {
            background: rgba(255,255,255,.02); border-radius: 14px;
            padding: 22px; border: 1px solid rgba(255,255,255,.06);
            box-shadow: 0 4px 20px rgba(0,0,0,.2);
            transition: transform .2s, box-shadow .2s;
            color: #fff;
            backdrop-filter: blur(10px);
        }
        .stat-card:hover { transform: translateY(-3px); box-shadow: 0 8px 24px rgba(230,57,70,.15); }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem;
        }
        .stat-label { font-size: .75rem; text-transform: uppercase; letter-spacing: .8px; color: rgba(255,255,255,.5); margin-bottom: 4px; }
        .stat-value { font-size: 1.9rem; font-weight: 700; color: #fff; line-height: 1; }
        .stat-trend { font-size: .78rem; margin-top: 8px; }

        /* Panel cards (translucent containers for lists and forms) */
        .panel-card {
            background: rgba(255,255,255,.02); border-radius: 14px;
            box-shadow: 0 4px 20px rgba(0,0,0,.2);
            border: 1px solid rgba(255,255,255,.06); overflow: hidden;
            backdrop-filter: blur(10px);
            color: #fff;
        }
        .panel-card .card-header {
            background: transparent; border-bottom: 1px solid rgba(255,255,255,.06);
            padding: 18px 22px; font-weight: 600; font-size: .95rem;
            color: #fff;
        }

        /* Tables */
        .table {
            color: #fff !important;
        }
        .table th { 
            font-size: .78rem; text-transform: uppercase; letter-spacing: .6px; 
            color: rgba(255,255,255,.5) !important; font-weight: 600; border-top: none; 
            border-bottom: 1px solid rgba(255,255,255,.06);
        }
        .table td {
            color: rgba(255,255,255,.85) !important;
            border-bottom: 1px solid rgba(255,255,255,.04) !important;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(255,255,255,.02) !important;
        }

        /* Badges */
        .badge-pending  { background: rgba(255,193,7,.15); color: #ffc107; border: 1px solid rgba(255,193,7,.2); }
        .badge-approved { background: rgba(25,135,84,.15); color: #2ec4b6; border: 1px solid rgba(25,135,84,.2); }
        .badge-rejected { background: rgba(230,57,70,.15); color: #e63946; border: 1px solid rgba(230,57,70,.2); }
    </style>
</head>
<body>
    @include('sweetalert::alert')

    {{-- NAVBAR --}}
    <nav class="navbar-gym">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="brand">GYM<span>VERSE</span></a>
            <div class="d-flex align-items-center gap-2">
                <span class="nav-username d-none d-md-inline-flex" style="font-size:.85rem;">
                    <i class="bi bi-person-circle text-danger"></i>{{ Auth::user()->name }}
                </span>
                <a href="{{ route('home') }}" class="btn-outline-red">Back to Home</a>
                <a href="{{ route('logout') }}" class="btn-red">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container profile-container">
        {{-- Header Info --}}
        <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div>
                    <h2 class="mb-1" style="font-weight:700;">Welcome, {{ Auth::user()->name }}!</h2>
                    <p class="mb-0 text-white-50 small"><i class="bi bi-envelope me-1"></i> {{ Auth::user()->email }}</p>
                </div>
            </div>
            <div>
                @if(Auth::user()->isAdmin == 1)
                <span class="badge" style="background: rgba(230,57,70,.15); color: #e63946; border: 1px solid rgba(230,57,70,.25); padding: 8px 16px; border-radius: 20px; font-weight: 600;">
                    <i class="bi bi-shield-lock me-1"></i> Admin Dashboard
                </span>
                @else
                <span class="badge" style="background: rgba(230,57,70,.15); color: #e63946; border: 1px solid rgba(230,57,70,.25); padding: 8px 16px; border-radius: 20px; font-weight: 600;">
                    <i class="bi bi-shield-check me-1"></i> Member Dashboard
                </span>
                @endif
            </div>
        </div>

        {{-- Tabbed Switcher --}}
        <div class="tab-menu">
            @if(Auth::user()->isAdmin == 1)
                <a href="{{ route('viewAdminPanel') }}" class="tab-btn {{ Route::is('viewAdminPanel') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-1"></i> Overview
                </a>
                <a href="{{ route('viewServiceList') }}" class="tab-btn {{ Route::is('viewServiceList') || Route::is('viewServiceAddForm') || Route::is('viewServiceEditForm') ? 'active' : '' }}">
                    <i class="bi bi-gear me-1"></i> Packages
                </a>
                <a href="{{ route('viewTrainerList') }}" class="tab-btn {{ Route::is('viewTrainerList') || Route::is('viewTrainerAddForm') || Route::is('viewTrainerEditForm') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-1"></i> Trainers
                </a>
                <a href="{{ route('viewBookingList') }}" class="tab-btn {{ Route::is('viewBookingList') ? 'active' : '' }}">
                    <i class="bi bi-calendar2-check me-1"></i> Subscriptions
                </a>
                <a href="{{ route('viewUserList') }}" class="tab-btn {{ Route::is('viewUserList') ? 'active' : '' }}">
                    <i class="bi bi-people me-1"></i> Members
                </a>
            @endif

            @if(Route::is('profile'))
                <button class="tab-btn" id="btn-view" onclick="switchTab('view')">
                    <i class="bi bi-person-circle me-1"></i> View Profile
                </button>
                <button class="tab-btn" id="btn-packages" onclick="switchTab('packages')">
                    <i class="bi bi-box-seam me-1"></i> My Packages
                </button>
                <button class="tab-btn" id="btn-edit" onclick="switchTab('edit')">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profile & Security
                </button>
            @else
                <a href="{{ route('profile') }}?tab=view" class="tab-btn">
                    <i class="bi bi-person-circle me-1"></i> View Profile
                </a>
                <a href="{{ route('profile') }}?tab=packages" class="tab-btn">
                    <i class="bi bi-box-seam me-1"></i> My Packages
                </a>
                <a href="{{ route('profile') }}?tab=edit" class="tab-btn">
                    <i class="bi bi-pencil-square me-1"></i> Edit Profile & Security
                </a>
            @endif
        </div>

        {{-- Main Page Content --}}
        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>
