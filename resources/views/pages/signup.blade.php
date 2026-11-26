<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign Up — GymVerse</title>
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
            display: flex; align-items: center; justify-content: center;
            position: relative; overflow-y: auto; padding: 60px 24px;
        }
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(230,57,70,.2) 0%, transparent 70%);
            top: -100px; left: -100px; pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(244,162,97,.15) 0%, transparent 70%);
            bottom: -50px; right: -50px; pointer-events: none;
        }
        .auth-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.1);
            backdrop-filter: blur(20px);
            border-radius: 20px; padding: 44px 40px;
            width: 100%; max-width: 460px;
            position: relative; z-index: 1;
        }
        .brand-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: linear-gradient(135deg, #e63946, #f4a261);
            color: #fff; border-radius: 10px;
            padding: 7px 14px; font-size: .85rem; font-weight: 700;
            letter-spacing: .5px; margin-bottom: 28px;
        }
        h1 { color: #fff; font-size: 1.8rem; font-weight: 800; margin-bottom: 6px; }
        .subtitle { color: rgba(255,255,255,.45); font-size: .9rem; margin-bottom: 32px; }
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
        .btn-gym {
            background: linear-gradient(135deg, #e63946, #c1121f);
            border: none; color: #fff; border-radius: 10px;
            padding: 12px; font-size: 1rem; font-weight: 600;
            width: 100%; transition: all .2s; font-family: 'Outfit', sans-serif;
        }
        .btn-gym:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(230,57,70,.4); color: #fff; }
        .divider { color: rgba(255,255,255,.25); text-align: center; margin: 20px 0; font-size: .85rem; }
        .link-light-gym { color: #f4a261; text-decoration: none; font-weight: 600; }
        .link-light-gym:hover { color: #e63946; }
        @media (max-width: 480px) { .auth-card { padding: 32px 24px; } }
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
    </style>
</head>
<body>
    @include('sweetalert::alert')

    <div class="auth-card">
        <div class="brand-badge"><i class="bi bi-lightning-charge-fill"></i> GymVerse</div>
        <h1>Join GymVerse!</h1>
        <p class="subtitle">Create your account and start your fitness journey.</p>

        <form action="{{ route('signup') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" id="signup_name"
                       class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                       placeholder="John Doe"
                       value="{{ old('name') }}">
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="signup_email"
                       class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       placeholder="you@example.com"
                       value="{{ old('email') }}">
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Phone Number</label>
                <input type="text" name="phone" id="signup_phone"
                       class="form-control {{ $errors->has('phone') ? 'is-invalid' : '' }}"
                       placeholder="+880 1712 345 678"
                       value="{{ old('phone') }}">
                @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Age</label>
                    <input type="number" name="age" id="signup_age"
                           class="form-control {{ $errors->has('age') ? 'is-invalid' : '' }}"
                           placeholder="e.g. 25"
                           value="{{ old('age') }}">
                    @error('age') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Gender</label>
                    <select name="gender" id="signup_gender"
                            class="form-select {{ $errors->has('gender') ? 'is-invalid' : '' }}">
                        <option value="">Select</option>
                        <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-6 mb-3">
                    <label class="form-label">Height (cm)</label>
                    <input type="number" name="height" id="signup_height"
                           class="form-control {{ $errors->has('height') ? 'is-invalid' : '' }}"
                           placeholder="e.g. 175"
                           value="{{ old('height') }}">
                    @error('height') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-6 mb-3">
                    <label class="form-label">Weight (kg)</label>
                    <input type="number" step="0.1" name="weight" id="signup_weight"
                           class="form-control {{ $errors->has('weight') ? 'is-invalid' : '' }}"
                           placeholder="e.g. 70.5"
                           value="{{ old('weight') }}">
                    @error('weight') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row">
                <div class="col-6 mb-4">
                    <label class="form-label">Password</label>
                    <div class="position-relative">
                        <input type="password" name="password" id="signup_password"
                               class="form-control pe-5 {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="At least 6 characters">
                        <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('signup_password', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                </div>
                <div class="col-6 mb-4">
                    <label class="form-label">Confirm Password</label>
                    <div class="position-relative">
                        <input type="password" name="password_confirmation" id="signup_password_confirmation"
                               class="form-control pe-5 {{ $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="Repeat password">
                        <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('signup_password_confirmation', this)">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-gym" id="signup_submit">
                <i class="bi bi-person-plus me-2"></i>Create Account
            </button>
        </form>

        <div class="divider">
            <a href="{{ route('login') }}" style="color: rgba(255,255,255,.5); text-decoration: none;">
                Already have an account? <span class="link-light-gym">Log in →</span>
            </a>
        </div>
    </div>
    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        }
    </script>
</body>
</html>
