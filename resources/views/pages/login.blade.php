<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — GymVerse</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-y: auto;
            padding: 40px 24px;
        }
        body::before {
            content: '';
            position: absolute;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(230,57,70,.25) 0%, transparent 70%);
            top: -100px; right: -100px;
            pointer-events: none;
        }
        body::after {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(244,162,97,.15) 0%, transparent 70%);
            bottom: -50px; left: -50px;
            pointer-events: none;
        }
        .auth-card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.1);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            padding: 44px 40px;
            width: 100%;
            max-width: 420px;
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
        .form-control {
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.12);
            color: #fff; border-radius: 10px; padding: 11px 14px;
            font-family: 'Outfit', sans-serif;
        }
        .form-control:focus {
            background: rgba(255,255,255,.09);
            border-color: #e63946; box-shadow: 0 0 0 3px rgba(230,57,70,.2);
            color: #fff;
        }
        .form-control::placeholder { color: rgba(255,255,255,.25); }
        .btn-gym {
            background: linear-gradient(135deg, #e63946, #c1121f);
            border: none; color: #fff; border-radius: 10px;
            padding: 12px; font-size: 1rem; font-weight: 600;
            width: 100%; transition: all .2s;
            font-family: 'Outfit', sans-serif;
        }
        .btn-gym:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(230,57,70,.4); color: #fff; }
        .divider { color: rgba(255,255,255,.25); text-align: center; margin: 20px 0; font-size: .85rem; }
        .link-light-gym { color: #f4a261; text-decoration: none; font-weight: 600; }
        .link-light-gym:hover { color: #e63946; }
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
        <h1>Welcome Back!</h1>
        <p class="subtitle">Log in to access your gym account.</p>

        <form action="{{ route('loginCheck') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" id="login_email"
                       class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                       placeholder="you@example.com"
                       value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <div class="position-relative">
                    <input type="password" name="password" id="login_password"
                           class="form-control pe-5 {{ $errors->has('password') ? 'is-invalid' : '' }}"
                           placeholder="••••••••" required>
                    <button type="button" class="btn-toggle-password" onclick="togglePasswordVisibility('login_password', this)">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn-gym" id="login_submit">
                <i class="bi bi-box-arrow-in-right me-2"></i>Log In
            </button>
        </form>

        <div class="divider">
            <a href="{{ route('viewSignup') }}" style="color: rgba(255,255,255,.5); text-decoration: none;">
                Don't have an account? <span class="link-light-gym">Create an account →</span>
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
