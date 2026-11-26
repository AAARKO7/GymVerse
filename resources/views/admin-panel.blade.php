<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GymVerse Admin — @yield('page_title', 'Dashboard')</title>
    <link href="/site/css/bootstrap.min.css" rel="stylesheet">
    <link href="/site/lib/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/site/css/fonts.css" rel="stylesheet">
    <style>
        :root {
            --gym-red:      #e63946;
            --gym-orange:   #f4a261;
            --sidebar-bg:   #0a0a12;
            --sidebar-w:    260px;
            --content-bg:   #0a0a12;
        }

        * { box-sizing: border-box; }
        body { 
            font-family: 'Outfit', sans-serif; 
            background: var(--content-bg); 
            color: #fff;
            margin: 0; 
            position: relative;
            overflow-x: hidden;
            min-height: 100vh;
        }
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(230,57,70,.08) 0%, transparent 70%);
            top: -100px; left: -100px; pointer-events: none;
            z-index: 0;
        }

        /* ── Sidebar ── */
        #sidebarMenu {
            width: var(--sidebar-w);
            min-height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid rgba(255, 255, 255, 0.05);
            display: flex;
            flex-direction: column;
            transition: transform .3s ease;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 10;
        }

        #sidebarMenu .brand {
            display: flex; align-items: center; gap: 10px;
            padding: 22px 20px 16px;
            border-bottom: 1px solid rgba(255,255,255,.05);
        }
        #sidebarMenu .brand-icon {
            width: 38px; height: 38px; border-radius: 10px;
            background: linear-gradient(135deg, var(--gym-red), var(--gym-orange));
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff; flex-shrink: 0;
        }
        #sidebarMenu .brand-name { font-size: 1.1rem; font-weight: 700; color: #fff; }
        #sidebarMenu .brand-sub  { font-size: .7rem; color: rgba(255,255,255,.4); text-transform: uppercase; letter-spacing: 1px; }

        .nav-section-label {
            font-size: .65rem; font-weight: 600; text-transform: uppercase;
            letter-spacing: 1.5px; color: rgba(255,255,255,.35);
            padding: 18px 20px 6px;
        }

        #sidebarMenu .nav-link {
            color: rgba(255,255,255,.6);
            padding: 9px 20px;
            border-radius: 8px;
            margin: 2px 10px;
            display: flex; align-items: center; gap: 10px;
            font-size: .9rem; font-weight: 500;
            transition: all .2s;
        }
        #sidebarMenu .nav-link i { font-size: 1.05rem; }
        #sidebarMenu .nav-link:hover,
        #sidebarMenu .nav-link.active {
            color: #fff;
            background: rgba(230,57,70,.15);
        }
        #sidebarMenu .nav-link.active {
            background: linear-gradient(90deg, rgba(230,57,70,.25), rgba(244,162,97,.1));
            border-left: 3px solid var(--gym-red);
            padding-left: 17px;
        }

        .sidebar-user {
            margin-top: auto;
            padding: 16px 20px;
            border-top: 1px solid rgba(255,255,255,.05);
            display: flex; align-items: center; gap: 12px;
        }
        .sidebar-user-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: linear-gradient(135deg, var(--gym-red), var(--gym-orange));
            display: flex; align-items: center; justify-content: center;
            color: #fff; font-size: 1rem; flex-shrink: 0;
        }
        .sidebar-user-name  { font-size: .875rem; font-weight: 600; color: #fff; }
        .sidebar-user-role  { font-size: .72rem; color: rgba(255,255,255,.35); }

        /* ── Backdrop (mobile) ── */
        .sidebar-backdrop {
            display: none;
            position: fixed; inset: 0;
            background: rgba(0,0,0,.7); z-index: 1040;
        }

        @media (max-width: 991.98px) {
            #sidebarMenu {
                position: fixed; top: 0; left: 0; z-index: 1050;
                transform: translateX(-100%);
            }
            #sidebarMenu.show { transform: translateX(0); }
            .sidebar-backdrop.show { display: block; }
        }

        /* ── Topbar ── */
        .topbar {
            background: rgba(10,10,18,.9);
            border-bottom: 1px solid rgba(255,255,255,.05);
            backdrop-filter: blur(10px);
            padding: 14px 28px;
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-title  { font-size: 1.15rem; font-weight: 700; color: #fff; }
        .topbar-sub    { font-size: .8rem; color: rgba(255,255,255,.5); margin-top: 1px; }

        /* ── Stat Cards ── */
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

        /* ── Cards ── */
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

        /* ── Tables ── */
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

        /* ── Form Controls (Dark Theme Compatibility) ── */
        .form-control, .form-select {
            background-color: rgba(255, 255, 255, 0.03) !important;
            border: 1px solid rgba(255, 255, 255, 0.08) !important;
            color: #fff !important;
            border-radius: 8px;
            padding: 10px 14px;
        }
        .form-control:focus, .form-select:focus {
            background-color: rgba(255, 255, 255, 0.05) !important;
            border-color: var(--gym-red) !important;
            box-shadow: 0 0 0 0.25rem rgba(230, 57, 70, 0.2) !important;
        }
        .form-control::placeholder {
            color: rgba(255, 255, 255, 0.35) !important;
        }
        .form-text {
            color: rgba(255, 255, 255, 0.4) !important;
        }

        /* ── Badges ── */
        .badge-pending  { background: rgba(255,193,7,.15); color: #ffc107; border: 1px solid rgba(255,193,7,.2); }
        .badge-approved { background: rgba(25,135,84,.15); color: #2ec4b6; border: 1px solid rgba(25,135,84,.2); }
        .badge-rejected { background: rgba(230,57,70,.15); color: #e63946; border: 1px solid rgba(230,57,70,.2); }

        /* ── Content wrapper ── */
        .content-wrapper { flex: 1; min-width: 0; overflow-x: hidden; z-index: 1; position: relative; }
        .content-inner   { padding: 24px 28px; }

        @media (max-width: 576px) {
            .content-inner { padding: 16px; }
        }
    </style>
    </style>
</head>
<body>
    @include('sweetalert::alert')
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <div class="d-flex">
        @include('common.admin-panel.sidebar')

        <div class="content-wrapper">
            <div class="topbar">
                <div class="d-flex align-items-center gap-3">
                    <button class="btn btn-sm btn-outline-secondary d-lg-none" id="sidebarToggleBtn" type="button">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <div class="topbar-title">@yield('page_title', 'Dashboard')</div>
                        <div class="topbar-sub">@yield('page_sub', 'GymVerse Admin Panel')</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary d-none d-md-inline-flex align-items-center gap-1">
                        <i class="bi bi-box-arrow-up-right"></i> View Site
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-sm btn-danger">
                        <i class="bi bi-power"></i> Logout
                    </a>
                </div>
            </div>

            <div class="content-inner">
                @yield('content')
            </div>
        </div>
    </div>

    <script>
        const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
        const sidebarCloseBtn  = document.getElementById('sidebarCloseBtn');
        const sidebarMenu      = document.getElementById('sidebarMenu');
        const sidebarBackdrop  = document.getElementById('sidebarBackdrop');

        function openSidebar()  { sidebarMenu.classList.add('show'); sidebarBackdrop.classList.add('show'); }
        function closeSidebar() { sidebarMenu.classList.remove('show'); sidebarBackdrop.classList.remove('show'); }

        sidebarToggleBtn?.addEventListener('click', openSidebar);
        sidebarCloseBtn?.addEventListener('click', closeSidebar);
        sidebarBackdrop?.addEventListener('click', closeSidebar);
    </script>
</body>
</html>
