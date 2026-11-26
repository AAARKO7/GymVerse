<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $package->title }} — GymVerse</title>
    <link href="/site/css/bootstrap.min.css" rel="stylesheet">
    <link href="/site/lib/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/site/css/fonts.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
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
            display: inline-flex; align-items: center; justify-content: center;
        }
        .btn-outline-red:hover { background: #e63946; color: #fff; }
        .btn-red {
            background: linear-gradient(135deg, #e63946, #c1121f); border: none; color: #fff;
            border-radius: 8px; padding: 8px 16px; font-size: .85rem; font-weight: 600;
            transition: all .2s; text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center;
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

        .card-detail-wrap {
            background: rgba(255,255,255,.03);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 20px;
            padding: 40px;
            backdrop-filter: blur(15px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.35);
        }
        .detail-img-wrapper {
            overflow: hidden;
            border-radius: 12px;
            border: 1px solid rgba(255,255,255,.06);
            height: 380px !important;
        }
        .detail-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            transition: transform .5s ease;
        }
        .detail-img-wrapper:hover .detail-img {
            transform: scale(1.05);
        }
        .detail-tag {
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #e63946;
            font-weight: 700;
        }
        .detail-title {
            font-size: 2.2rem;
            letter-spacing: -0.5px;
        }
        .detail-price {
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, #fff, #e63946);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
        }
        @media (max-width: 768px) {
            .detail-img-wrapper {
                height: 280px !important;
                margin-bottom: 20px;
            }
            .card-detail-wrap {
                padding: 24px;
            }
        }
    </style>
</head>
<body>
    @include('sweetalert::alert')

    {{-- NAVBAR --}}
    <nav class="navbar-gym">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="brand">GYM<span>VERSE</span></a>
            <div class="d-flex align-items-center gap-2">
            @auth
                @if(Auth::user()->isAdmin)
                    <a href="{{ route('viewAdminPanel') }}" class="nav-username" style="font-size:.85rem;text-decoration:none;">
                        <i class="bi bi-shield-lock text-danger"></i>{{ Auth::user()->name }}
                    </a>
                @else
                    <a href="{{ route('profile') }}" class="nav-username" style="font-size:.85rem;text-decoration:none;">
                        <i class="bi bi-person-circle text-danger"></i>{{ Auth::user()->name }}
                    </a>
                @endif
                <a href="{{ route('home') }}" class="btn-outline-red" style="font-size:.85rem;padding:7px 16px;">Back to Home</a>
                <a href="{{ route('logout') }}" class="btn-red" style="font-size:.85rem;padding:8px 16px;">Logout</a>
            @else
                <a href="{{ route('home') }}" class="btn-outline-red" style="font-size:.85rem;padding:7px 16px;">Back to Home</a>
                <a href="{{ route('login') }}" class="btn-outline-red" style="font-size:.85rem;padding:7px 16px;">Login</a>
                <a href="{{ route('viewSignup') }}" class="btn-red" style="font-size:.85rem;padding:8px 16px;">Sign Up</a>
            @endauth
            </div>
        </div>
    </nav>

    <div class="container py-5" style="max-width: 950px;">
        <div class="card-detail-wrap">
            <div class="row g-4 align-items-stretch">
                <div class="col-md-5">
                    <div class="detail-img-wrapper h-100">
                        <img src="{{ $package->image_url }}" alt="{{ $package->title }}" class="detail-img">
                    </div>
                </div>
                <div class="col-md-7 d-flex flex-column justify-content-between">
                    <div class="p-2">
                        <div class="detail-tag mb-2"><i class="bi bi-star-fill me-1"></i>Premium Package Option</div>
                        <h2 class="detail-title text-white fw-bold mb-3">{{ $package->title }}</h2>
                        
                        <div class="mb-4">
                            <span class="detail-price">${{ number_format($package->price, 2) }}</span>
                            <span class="fs-5 text-muted">/ month</span>
                        </div>
                        
                        <div class="detail-desc text-white-50 mb-4" style="line-height: 1.8; font-size: 1.05rem;">
                            {!! nl2br(e($package->description)) !!}
                        </div>
                    </div>
                    
                    <div class="d-flex gap-3 p-2">
                        <a href="{{ route('home') }}?select_service_id={{ $package->id }}" class="btn-red text-center flex-grow-1" style="padding:14px; font-size:1rem; border-radius:10px; text-decoration:none;">
                            <i class="bi bi-credit-card me-2"></i>Subscribe to This Package
                        </a>
                        <a href="{{ route('home') }}#services" class="btn-outline-red text-center" style="padding:14px 24px; font-size:1rem; border-radius:10px; text-decoration:none;">
                            Back to Packages
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
