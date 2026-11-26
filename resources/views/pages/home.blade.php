<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="GymVerse — Premium fitness center. Join now for world-class training, expert coaches, and state-of-the-art facilities.">
    <title>GymVerse — Forge Your Legend</title>

    <link href="/site/css/bootstrap.min.css" rel="stylesheet">
    <link href="/site/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="/site/lib/owlcarousel/assets/owl.theme.default.min.css" rel="stylesheet">
    <link href="/site/lib/animate/animate.min.css" rel="stylesheet">
    <link href="/site/lib/bootstrap-icons/bootstrap-icons.min.css" rel="stylesheet">
    <link href="/site/css/fonts.css" rel="stylesheet">

    <style>
        :root {
            --red:    #e63946;
            --orange: #f4a261;
            --dark:   #0a0a12;
            --dark2:  #111120;
            --card:   rgba(255,255,255,.04);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        a {
            color: inherit;
            text-decoration: none;
            transition: color .2s;
        }
        a:hover {
            color: var(--red);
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
        html { scroll-behavior: smooth; }
        body { font-family: 'Outfit', sans-serif; background: var(--dark); color: #fff; overflow-x: hidden; }

        /* ── Navbar ── */
        .navbar-gym {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            padding: 16px 0;
            transition: background .3s, backdrop-filter .3s, box-shadow .3s;
        }
        .navbar-gym.scrolled {
            background: rgba(10,10,18,.9);
            backdrop-filter: blur(16px);
            box-shadow: 0 2px 20px rgba(0,0,0,.4);
        }
        .navbar-gym .brand { font-family: 'Bebas Neue', sans-serif; font-size: 1.8rem; color: #fff; text-decoration: none; letter-spacing: 1px; }
        .navbar-gym .brand span { color: var(--red); }
        .navbar-gym .nav-link { color: rgba(255,255,255,.8) !important; font-weight: 500; transition: color .2s; }
        .navbar-gym .nav-link:hover { color: var(--red) !important; }
        .btn-red { background: var(--red); color: #fff; border: none; border-radius: 8px; padding: 9px 22px; font-weight: 600; transition: all .2s; }
        .btn-red:hover { background: #c1121f; transform: translateY(-1px); color: #fff; }
        .btn-outline-red { border: 2px solid var(--red); color: var(--red); border-radius: 8px; padding: 7px 20px; font-weight: 600; background: transparent; transition: all .2s; }
        .btn-outline-red:hover { background: var(--red); color: #fff; }
        .navbar-gym .nav-username {
            color: #fff;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 14px;
            border-radius: 8px;
            transition: all 0.2s ease;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.08);
        }
        .navbar-gym .nav-username:hover {
            color: var(--red);
            background: rgba(230, 57, 70, 0.08);
            border-color: rgba(230, 57, 70, 0.2);
            transform: translateY(-1px);
        }

        /* ── Hero ── */
        #hero {
            min-height: 100vh;
            display: flex; align-items: center;
            background: linear-gradient(135deg, #0a0a12 0%, #1a0a0e 60%, #0a0a12 100%);
            position: relative; overflow: hidden;
            padding: 100px 0 60px;
        }
        #hero::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 70% 50%, rgba(230,57,70,.2) 0%, transparent 60%);
            pointer-events: none;
        }
        .hero-tag { display: inline-flex; align-items: center; gap: 8px; background: rgba(230,57,70,.15); border: 1px solid rgba(230,57,70,.3); color: var(--red); border-radius: 20px; padding: 6px 16px; font-size: .85rem; font-weight: 600; margin-bottom: 20px; }
        .hero-title { font-family: 'Bebas Neue', sans-serif; font-size: clamp(3.5rem, 8vw, 7rem); line-height: 1; color: #fff; margin-bottom: 24px; }
        .hero-title span { color: var(--red); }
        .hero-desc { color: rgba(255,255,255,.6); font-size: 1.1rem; line-height: 1.7; max-width: 480px; margin-bottom: 36px; }
        .hero-stats { display: flex; gap: 40px; margin-top: 50px; }
        .hero-stat-num { font-family: 'Bebas Neue', sans-serif; font-size: 2.8rem; color: var(--red); line-height: 1; }
        .hero-stat-label { color: rgba(255,255,255,.5); font-size: .82rem; text-transform: uppercase; letter-spacing: 1px; }
        .hero-image-wrap { position: relative; }
        .hero-glow {
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(230,57,70,.3), transparent 70%);
            top: 50%; left: 50%; transform: translate(-50%,-50%);
            border-radius: 50%;
        }
        .hero-img { position: relative; z-index: 1; border-radius: 20px; width: 100%; max-width: 500px; object-fit: cover; object-position: center 20%; height: 520px; }

        /* ── Section commons ── */
        .section { padding: 100px 0; }
        .section-dark { background: var(--dark2); }
        .section-tag { display: inline-block; color: var(--red); font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 12px; }
        .section-title { font-family: 'Bebas Neue', sans-serif; font-size: clamp(2.4rem, 4vw, 3.5rem); color: #fff; line-height: 1.1; margin-bottom: 16px; }
        .section-title span { color: var(--red); }
        .section-sub { color: rgba(255,255,255,.5); font-size: 1rem; line-height: 1.7; max-width: 600px; }

        /* ── About ── */
        .about-img { border-radius: 16px; width: 100%; height: 440px; object-fit: cover; object-position: center; }
        .about-check { display: flex; align-items: center; gap: 12px; margin-bottom: 14px; }
        .about-check i { color: var(--red); font-size: 1.1rem; flex-shrink: 0; }

        /* ── Services ── */
        .service-card {
            background: var(--card);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px; overflow: hidden;
            transition: transform .3s, border-color .3s, box-shadow .3s;
        }
        .service-card:hover {
            transform: translateY(-6px);
            border-color: rgba(230,57,70,.4);
            box-shadow: 0 16px 40px rgba(230,57,70,.15);
        }
        .service-img-wrapper { width: 100%; height: 250px; overflow: hidden; }
        .service-img { width: 100%; height: 100%; object-fit: cover; object-position: center 20%; transition: transform .5s ease; }
        .service-card:hover .service-img { transform: scale(1.08); }
        .service-body { padding: 20px; }
        .service-body h5 { color: #fff; font-weight: 700; margin-bottom: 8px; }
        .service-body p { color: rgba(255,255,255,.5); font-size: .9rem; line-height: 1.6; }

        /* ── BMI ── */
        .bmi-card {
            background: linear-gradient(135deg, rgba(230,57,70,.12), rgba(244,162,97,.08));
            border: 1px solid rgba(230,57,70,.2);
            border-radius: 20px; padding: 40px;
        }
        .bmi-result { font-family: 'Bebas Neue', sans-serif; font-size: 4rem; color: var(--red); }
        .bmi-form .form-control {
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
            color: #fff; border-radius: 10px;
        }
        .bmi-form .form-control:focus { border-color: var(--red); box-shadow: 0 0 0 3px rgba(230,57,70,.2); color: #fff; }
        .bmi-form .form-label { color: rgba(255,255,255,.7); font-size: .9rem; }

        /* ── Booking ── */
        .booking-form {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 20px; padding: 40px;
        }
        .booking-form .form-control, .booking-form .form-select {
            background: rgba(255,255,255,.06); border: 1px solid rgba(255,255,255,.12);
            color: #fff; border-radius: 10px; font-family: 'Outfit', sans-serif;
        }
        .booking-form .form-control:focus, .booking-form .form-select:focus {
            border-color: var(--red); box-shadow: 0 0 0 3px rgba(230,57,70,.2); color: #fff;
        }
        .booking-form .form-control::placeholder { color: rgba(255,255,255,.25); }
        .booking-form .form-label { color: rgba(255,255,255,.7); font-size: .9rem; }
        .booking-form select option { background: #1a1a2e; }

        /* ── Trainers ── */
        .trainer-card {
            background: var(--card); border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px; overflow: hidden; text-align: center;
            transition: transform .3s, border-color .3s, box-shadow .3s;
        }
        .trainer-card:hover { transform: translateY(-5px); border-color: rgba(230,57,70,.3); box-shadow: 0 10px 30px rgba(230,57,70,0.1); }
        .trainer-img-wrapper { width: 100%; height: 280px; overflow: hidden; }
        .trainer-img { width: 100%; height: 100%; object-fit: cover; object-position: center 20%; transition: transform .5s ease; }
        .trainer-card:hover .trainer-img { transform: scale(1.08); }
        .trainer-body { padding: 20px; }
        .trainer-name { color: #fff; font-weight: 700; font-size: 1.1rem; margin-bottom: 4px; }

        /* ── Testimonials ── */
        .testimonial-card {
            background: var(--card); border: 1px solid rgba(255,255,255,.08);
            border-radius: 16px; padding: 28px;
        }
        .stars { color: #ffc107; margin-bottom: 12px; }
        .testimonial-text { color: rgba(255,255,255,.7); font-size: .95rem; line-height: 1.7; margin-bottom: 20px; }
        .testimonial-author img { width: 48px; height: 48px; border-radius: 50%; object-fit: cover; }
        .testimonial-name { color: #fff; font-weight: 600; font-size: .95rem; }
        .testimonial-role { color: rgba(255,255,255,.4); font-size: .82rem; }

        /* ── Footer ── */
        .footer { background: #07070f; padding: 60px 0 30px; border-top: 1px solid rgba(255,255,255,.06); }
        .footer-brand { font-family: 'Bebas Neue', sans-serif; font-size: 2rem; color: #fff; }
        .footer-brand span { color: var(--red); }
        .footer-desc { color: rgba(255,255,255,.4); font-size: .9rem; line-height: 1.7; max-width: 280px; margin-top: 12px; }
        .footer-title { color: #fff; font-weight: 700; font-size: .95rem; margin-bottom: 16px; }
        .footer a { color: rgba(255,255,255,.45); text-decoration: none; display: block; margin-bottom: 8px; font-size: .9rem; transition: color .2s; }
        .footer a:hover { color: var(--red); }
        .footer-bottom { border-top: 1px solid rgba(255,255,255,.06); padding-top: 24px; margin-top: 40px; text-align: center; color: rgba(255,255,255,.3); font-size: .85rem; }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--dark); }
        ::-webkit-scrollbar-thumb { background: var(--red); border-radius: 3px; }
    </style>
</head>
<body>
    @include('sweetalert::alert')

    {{-- ════════ NAVBAR ════════ --}}
    <nav class="navbar-gym" id="mainNavbar">
        <div class="container d-flex align-items-center justify-content-between">
            <a href="{{ route('home') }}" class="brand">GYM<span>VERSE</span></a>

            <div class="d-none d-lg-flex align-items-center gap-4">
                <a href="#about" class="nav-link">About</a>
                <a href="#services" class="nav-link">Packages</a>
                <a href="#trainers" class="nav-link">Trainers</a>
                <a href="#bmi" class="nav-link">BMI Calc</a>
                <a href="#booking" class="nav-link">Subscribe</a>
            </div>

            <div class="d-flex align-items-center gap-2">
            @auth
                @if(Auth::user()->isAdmin)
                    <a href="{{ route('viewAdminPanel') }}" class="nav-username" style="font-size:.85rem;text-decoration:none;">
                        <i class="bi bi-shield-lock text-danger"></i>{{ Auth::user()->name }}
                    </a>
                    <a href="{{ route('logout') }}" class="btn-outline-red" style="font-size:.85rem;padding:7px 16px;">Logout</a>
                @else
                    <a href="{{ route('profile') }}" class="nav-username" style="font-size:.85rem;text-decoration:none;">
                        <i class="bi bi-person-circle text-danger"></i>{{ Auth::user()->name }}
                    </a>
                    <a href="{{ route('logout') }}" class="btn-outline-red" style="font-size:.85rem;padding:7px 16px;">Logout</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-outline-red" style="font-size:.85rem;padding:7px 16px;">Login</a>
                <a href="{{ route('viewSignup') }}" class="btn-red" style="font-size:.85rem;padding:8px 16px;">Sign Up</a>
            @endauth

            </div>
        </div>
    </nav>

    {{-- ════════ HERO ════════ --}}
    <section id="hero">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <div class="hero-tag"><i class="bi bi-lightning-charge-fill"></i> #1 Fitness Center</div>
                    <h1 class="hero-title">Forge<br>Your <span>Legend</span></h1>
                    <p class="hero-desc">
                        Push your limits. Build your strength. Transform your life.
                        Join GymVerse — where champions are made every day.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <a href="#booking" class="btn-red" style="padding:14px 32px;font-size:1rem;">
                            <i class="bi bi-credit-card me-2"></i>Subscribe Now
                        </a>
                        <a href="#services" class="btn-outline-red" style="padding:12px 28px;font-size:1rem;">
                            Explore Packages
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="hero-image-wrap text-center">
                        <div class="hero-glow"></div>
                        <img src="/site/img/intro.jpg" alt="Gym Training" class="hero-img">
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ════════ ABOUT ════════ --}}
    <section id="about" class="section section-dark">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-6">
                    <img src="/site/img/gympic.jpg" alt="About GymVerse" class="about-img">
                </div>
                <div class="col-lg-6">
                    <div class="section-tag">About Us</div>
                    <h2 class="section-title">We Build <span>Champions</span><br>Not Just Members</h2>
                    <p class="section-sub mb-4">
                        GymVerse is more than a gym — it's a community of dedicated athletes, coaches, and dreamers. We provide the tools, the guidance, and the motivation to help you achieve goals you never thought possible.
                    </p>
                    <div class="about-check"><i class="bi bi-check-circle-fill"></i><span style="color:rgba(255,255,255,.75)">State-of-the-art equipment updated yearly</span></div>
                    <div class="about-check"><i class="bi bi-check-circle-fill"></i><span style="color:rgba(255,255,255,.75)">Certified personal trainers for every goal</span></div>
                    <div class="about-check"><i class="bi bi-check-circle-fill"></i><span style="color:rgba(255,255,255,.75)">Flexible membership plans to suit your lifestyle</span></div>
                    <div class="about-check"><i class="bi bi-check-circle-fill"></i><span style="color:rgba(255,255,255,.75)">Nutrition guidance and meal planning support</span></div>
                    <a href="#booking" class="btn-red mt-3 d-inline-block" style="padding:12px 28px">Start Today</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ════════ PACKAGES ════════ --}}
    <section id="services" class="section">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-tag">What We Offer</div>
                <h2 class="section-title">Membership <span>Packages</span></h2>
                <p class="section-sub mx-auto">Choose the perfect subscription package to reach your fitness goals. Flexible plans with premium benefits.</p>
            </div>

            @if($services->isEmpty())
            <div class="text-center py-5" style="color:rgba(255,255,255,.35)">
                <i class="bi bi-inbox fs-1 d-block mb-3"></i>
                No packages available yet. Check back soon!
            </div>
            @else
            <div class="row g-4">
                @foreach($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="service-card h-100 d-flex flex-column">
                        <div class="service-img-wrapper">
                            <img src="{{ $service->image_url }}" alt="{{ $service->title }}" class="service-img">
                        </div>
                        <div class="service-body d-flex flex-column flex-grow-1 justify-content-between">
                            <div>
                                <h5>{{ $service->title }}</h5>
                                <p class="mb-3">{{ Str::limit($service->description, 100) }}</p>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top border-secondary-subtle">
                                <span class="fs-4 fw-bold text-danger">${{ number_format($service->price, 2) }}<span class="fs-6 fw-normal text-muted">/mo</span></span>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('package.details', $service->id) }}" class="btn-outline-red" style="font-size:.85rem;padding:6px 12px;color:rgba(255,255,255,.65);border-color:rgba(255,255,255,.2);">
                                        Details
                                    </a>
                                    <a href="#booking" class="btn-outline-red" style="font-size:.85rem;padding:6px 16px" 
                                       onclick="document.querySelector('select[name=service_id]').value = '{{ $service->id }}'">
                                        Subscribe →
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    {{-- ════════ TRAINERS ════════ --}}
    <section id="trainers" class="section section-dark">
        <div class="container">
            <div class="text-center mb-5">
                <div class="section-tag">Meet the Team</div>
                <h2 class="section-title">Our Expert <span>Trainers</span></h2>
                <p class="section-sub mx-auto">Certified professionals dedicated to your success. Your goals become their mission.</p>
            </div>
            @if($trainers->isEmpty())
            <div class="text-center py-5" style="color:rgba(255,255,255,.35)">
                <i class="bi bi-people fs-1 d-block mb-3"></i>
                No trainers registered yet. Meet the team soon!
            </div>
            @else
            <div class="row g-4">
                @foreach($trainers as $trainer)
                <div class="col-md-6 col-lg-3">
                    <div class="trainer-card h-100 d-flex flex-column">
                        <div class="trainer-img-wrapper">
                            <img src="{{ $trainer->image_url }}" alt="{{ $trainer->name }}" class="trainer-img">
                        </div>
                        <div class="trainer-body d-flex flex-column flex-grow-1 justify-content-between text-center p-3">
                            <div>
                                <div class="trainer-name text-white fw-bold mb-2">{{ $trainer->name }}</div>
                                <p class="text-muted small mb-0">{{ $trainer->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </section>

    {{-- ════════ BMI CALCULATOR ════════ --}}
    <section id="bmi" class="section">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-5">
                    <div class="section-tag">Free Tool</div>
                    <h2 class="section-title">BMI <span>Calculator</span></h2>
                    <p class="section-sub mb-0">Find out your Body Mass Index instantly. Understanding your BMI is the first step toward a healthier you.</p>
                </div>
                <div class="col-lg-7">
                    <div class="bmi-card">
                        <div class="bmi-form">
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6">
                                    <label class="form-label">Height (cm)</label>
                                    <input type="number" id="bmi_height" class="form-control" placeholder="e.g. 175">
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Weight (kg)</label>
                                    <input type="number" id="bmi_weight" class="form-control" placeholder="e.g. 70">
                                </div>
                            </div>
                            <button class="btn-red w-100" id="bmi_calc_btn" onclick="calculateBMI()" style="padding:12px;border-radius:10px;font-size:1rem;">
                                <i class="bi bi-calculator me-2"></i>Calculate BMI
                            </button>
                        </div>
                        <div id="bmi_result" class="text-center mt-4" style="display:none">
                            <div class="bmi-result" id="bmi_value">-</div>
                            <div id="bmi_category" style="font-size:1.1rem;font-weight:600;margin-top:4px"></div>
                            <div id="bmi_advice" style="color:rgba(255,255,255,.5);font-size:.9rem;margin-top:8px"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ════════ SUBSCRIPTION FORM ════════ --}}
    <section id="booking" class="section section-dark">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-5">
                        <div class="section-tag">Get Started</div>
                        <h2 class="section-title">Choose <span>Subscription</span></h2>
                        <p class="section-sub mx-auto">Ready to transform? Select your preferred subscription package today. Our team will verify your subscription details within 24 hours.</p>
                    </div>

                    @auth
                    <div class="booking-form">
                        <form action="{{ route('createBooking') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                                           placeholder="Your full name" value="{{ old('name', Auth::user()->name) }}" required>
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Email *</label>
                                    <input type="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                                           placeholder="your@email.com" value="{{ old('email', Auth::user()->email) }}" required>
                                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Phone *</label>
                                    <input type="text" name="phone" class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                                           placeholder="+880 1712..." value="{{ old('phone', Auth::user()->phone) }}" required>
                                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-sm-6">
                                    <label class="form-label">Select Package *</label>
                                    <select name="service_id" class="form-select {{ $errors->has('service_id') ? 'is-invalid' : '' }}" required>
                                        <option value="">— Choose a package —</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                                {{ $service->title }} (${{ number_format($service->price, 2) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('service_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-12">
                                    <label class="form-label">Message (optional)</label>
                                    <textarea name="message" rows="3" class="form-control"
                                              placeholder="Any specific goals or questions?">{{ old('message') }}</textarea>
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn-red w-100" id="booking_submit" style="padding:14px;font-size:1rem;border-radius:10px;">
                                        <i class="bi bi-credit-card me-2"></i>Subscribe Now
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                    @else
                    <div class="booking-form text-center py-5">
                        <i class="bi bi-lock-fill fs-1 mb-3 d-block" style="color:var(--red)"></i>
                        <h4 class="text-white mb-2">Login Required</h4>
                        <p style="color:rgba(255,255,255,.5)" class="mb-4">You need to be logged in to choose a subscription.</p>
                        <div class="d-flex gap-3 justify-content-center">
                            <a href="{{ route('login') }}" class="btn-red" style="padding:12px 28px">Login</a>
                            <a href="{{ route('viewSignup') }}" class="btn-outline-red" style="padding:10px 24px">Sign Up Free</a>
                        </div>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </section>



    {{-- ════════ FOOTER ════════ --}}
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="footer-brand">GYM<span>VERSE</span></div>
                    <p class="footer-desc">Where champions are forged. Join us and start your transformation journey today.</p>
                </div>
                <div class="col-sm-4 col-lg-2">
                    <div class="footer-title">Quick Links</div>
                    <a href="#about">About</a>
                    <a href="#services">Packages</a>
                    <a href="#trainers">Trainers</a>
                    <a href="#booking">Subscribe</a>
                </div>
                <div class="col-sm-4 col-lg-2">
                    <div class="footer-title">Account</div>
                    @auth
                        <a href="{{ route('profile') }}">Profile</a>
                        <a href="{{ route('logout') }}">Logout</a>
                        @if(Auth::user()->isAdmin) <a href="{{ route('viewAdminPanel') }}">Admin Panel</a> @endif
                    @else
                        <a href="{{ route('login') }}">Login</a>
                        <a href="{{ route('viewSignup') }}">Sign Up</a>
                    @endauth
                </div>
                <div class="col-lg-4">
                    <div class="footer-title">Contact</div>
                    <div style="color:rgba(255,255,255,.45);font-size:.9rem;line-height:2">
                        <div><i class="bi bi-geo-alt me-2" style="color:var(--red)"></i>123 Fitness Ave, Dhaka, BD</div>
                        <div><i class="bi bi-telephone me-2" style="color:var(--red)"></i>+880 1712 345 678</div>
                        <div><i class="bi bi-envelope me-2" style="color:var(--red)"></i>info@gymverse.com</div>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                &copy; {{ date('Y') }} GymVerse. All rights reserved. Built with Laravel 12.
            </div>
        </div>
    </footer>

    {{-- Scripts --}}
    <script src="/site/lib/easing/easing.min.js"></script>
    <script src="/site/lib/owlcarousel/owl.carousel.min.js"></script>

    <script>
        // ── Auto-select package and scroll ──
        document.addEventListener('DOMContentLoaded', () => {
            const urlParams = new URLSearchParams(window.location.search);
            const selectServiceId = urlParams.get('select_service_id');
            if (selectServiceId) {
                const selectEl = document.querySelector('select[name=service_id]');
                if (selectEl) {
                    selectEl.value = selectServiceId;
                }
                const bookingSection = document.getElementById('booking');
                if (bookingSection) {
                    setTimeout(() => {
                        bookingSection.scrollIntoView({ behavior: 'smooth' });
                    }, 300);
                }
            }
        });

        // ── Navbar scroll effect ──
        const navbar = document.getElementById('mainNavbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        });

        // ── Smooth scroll for anchor links ──
        document.querySelectorAll('a[href^="#"]').forEach(a => {
            a.addEventListener('click', e => {
                const href = a.getAttribute('href');
                if (href === '#' || href === '') return;
                try {
                    const target = document.querySelector(href);
                    if (target) {
                        e.preventDefault();
                        target.scrollIntoView({ behavior: 'smooth' });
                    }
                } catch (err) {
                    // Ignore selector errors
                }
            });
        });

        // ── BMI Calculator ──
        function calculateBMI() {
            const height = parseFloat(document.getElementById('bmi_height').value) / 100;
            const weight = parseFloat(document.getElementById('bmi_weight').value);

            if (!height || !weight || height <= 0 || weight <= 0) {
                alert('Please enter valid height and weight.');
                return;
            }

            const bmi = (weight / (height * height)).toFixed(1);
            let category = '', advice = '', color = '';

            if (bmi < 18.5)      { category = 'Underweight'; advice = 'Consider a muscle-building programme.';   color = '#3b82f6'; }
            else if (bmi < 25.0) { category = 'Normal Weight'; advice = 'Great shape! Keep it up!';              color = '#22c55e'; }
            else if (bmi < 30.0) { category = 'Overweight'; advice = 'Try our cardio & nutrition programme.';    color = '#f59e0b'; }
            else                  { category = 'Obese'; advice = 'Our coaches can build a plan for you!';        color = '#e63946'; }

            document.getElementById('bmi_value').textContent    = bmi;
            document.getElementById('bmi_value').style.color    = color;
            document.getElementById('bmi_category').textContent = category;
            document.getElementById('bmi_category').style.color = color;
            document.getElementById('bmi_advice').textContent   = advice;
            document.getElementById('bmi_result').style.display = 'block';
        }

        // Allow pressing Enter in BMI fields
        ['bmi_height','bmi_weight'].forEach(id => {
            document.getElementById(id).addEventListener('keydown', e => {
                if (e.key === 'Enter') calculateBMI();
            });
        });
    </script>
</body>
</html>
