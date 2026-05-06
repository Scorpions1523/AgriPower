<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AgriPower — Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            background: #0a0e1a;
        }

        body::before {
            content: '';
            position: fixed;
            inset: -50%;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(120, 40, 200, 0.55) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(0, 180, 255, 0.45) 0%, transparent 55%),
                radial-gradient(ellipse at 60% 80%, rgba(0, 230, 180, 0.35) 0%, transparent 55%),
                radial-gradient(ellipse at 10% 90%, rgba(255, 60, 120, 0.3) 0%, transparent 50%);
            animation: aurora 12s ease-in-out infinite alternate;
            z-index: 0;
        }

        body::after {
            content: '';
            position: fixed;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(79,195,247,0.18) 0%, transparent 70%);
            top: -100px; right: -100px;
            animation: float 8s ease-in-out infinite;
            z-index: 0;
        }

        @keyframes aurora {
            0%   { transform: rotate(0deg) scale(1); }
            50%  { transform: rotate(8deg) scale(1.08); }
            100% { transform: rotate(-5deg) scale(1.04); }
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50%       { transform: translateY(40px); }
        }

        .stars {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
        }
        .star {
            position: absolute;
            border-radius: 50%;
            background: white;
            animation: twinkle var(--d, 3s) ease-in-out infinite;
            opacity: 0;
        }
        @keyframes twinkle {
            0%, 100% { opacity: 0; transform: scale(0.8); }
            50%       { opacity: var(--o, 0.7); transform: scale(1.2); }
        }

        [data-bs-theme="light"] body { background: #e8f4fd; }
        [data-bs-theme="light"] body::before {
            background:
                radial-gradient(ellipse at 20% 50%, rgba(100, 180, 255, 0.45) 0%, transparent 60%),
                radial-gradient(ellipse at 80% 20%, rgba(0, 220, 200, 0.35) 0%, transparent 55%),
                radial-gradient(ellipse at 60% 80%, rgba(180, 100, 255, 0.25) 0%, transparent 55%),
                radial-gradient(ellipse at 10% 90%, rgba(255, 180, 50, 0.25) 0%, transparent 50%);
        }
        [data-bs-theme="light"] .star { background: rgba(0,0,0,0.15); }

        .glass-card {
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.07);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 18px;
            box-shadow: 0 8px 40px rgba(0,0,0,0.35);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
        }
        [data-bs-theme="light"] .glass-card {
            background: rgba(255,255,255,0.55);
            border: 1px solid rgba(255,255,255,0.6);
            box-shadow: 0 8px 40px rgba(0,0,0,0.12);
        }

        .brand-title { color: #4fc3f7; font-weight: 700; letter-spacing: 1px; }
        #themeToggle { cursor: pointer; }

        .pw-wrapper {
            position: relative;
        }
        .pw-wrapper .form-control {
            padding-right: 48px;
            border-radius: 8px !important;
        }
        .toggle-pw {
            position: absolute;
            right: 6px;
            top: 50%;
            transform: translateY(-50%);
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: none;
            background: rgba(79, 195, 247, 0.12);
            color: #4fc3f7;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s, color 0.2s, box-shadow 0.2s, transform 0.15s;
            z-index: 5;
            font-size: 1rem;
        }
        .toggle-pw:hover {
            background: rgba(79, 195, 247, 0.28);
            box-shadow: 0 0 10px rgba(79, 195, 247, 0.5);
            color: #fff;
        }
        .toggle-pw:active {
            transform: translateY(-50%) scale(0.88);
        }
        .toggle-pw.visible {
            background: rgba(79, 195, 247, 0.22);
            color: #fff;
            box-shadow: 0 0 12px rgba(79, 195, 247, 0.6);
        }
        [data-bs-theme="light"] .toggle-pw {
            background: rgba(0, 119, 170, 0.1);
            color: #0077aa;
        }
        [data-bs-theme="light"] .toggle-pw:hover {
            background: rgba(0, 119, 170, 0.22);
            box-shadow: 0 0 10px rgba(0, 119, 170, 0.35);
            color: #005580;
        }
        [data-bs-theme="light"] .toggle-pw.visible {
            background: rgba(0, 119, 170, 0.2);
            color: #005580;
        }
    </style>
</head>
<body>
<div class="glass-card">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="brand-title mb-0"><i class="bi bi-lightning-charge-fill"></i> AgriPower</h4>
        <span id="themeToggle" title="Toggle theme" class="text-white-50 fs-5">
            <i class="bi bi-moon-stars-fill" id="themeIcon"></i>
        </span>
    </div>
    <h5 class="mb-4">Create Account</h5>

    @if($errors->any())
        <div class="alert alert-danger py-2">
            <ul class="mb-0 ps-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="pw-wrapper">
                <input type="password" name="password" id="password" class="form-control" required>
                <button type="button" class="toggle-pw" id="pwBtn" onclick="togglePw('password','pwIcon','pwBtn')">
                    <i class="bi bi-eye-slash" id="pwIcon"></i>
                </button>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Confirm Password</label>
            <div class="pw-wrapper">
                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                <button type="button" class="toggle-pw" id="pwBtn2" onclick="togglePw('password_confirmation','pwIcon2','pwBtn2')">
                    <i class="bi bi-eye-slash" id="pwIcon2"></i>
                </button>
            </div>
        </div>
        <button type="submit" class="btn btn-success w-100">Register</button>
    </form>
    <p class="text-center mt-3 mb-0 small">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </p>
</div>
<!-- Stars -->
<div class="stars" id="stars"></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Theme
    const html = document.documentElement;
    const icon = document.getElementById('themeIcon');
    const saved = localStorage.getItem('theme') || 'dark';
    html.setAttribute('data-bs-theme', saved);
    icon.className = saved === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
    document.getElementById('themeToggle').addEventListener('click', () => {
        const next = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        html.setAttribute('data-bs-theme', next);
        localStorage.setItem('theme', next);
        icon.className = next === 'dark' ? 'bi bi-moon-stars-fill' : 'bi bi-sun-fill';
    });

    // Stars
    const container = document.getElementById('stars');
    for (let i = 0; i < 80; i++) {
        const s = document.createElement('div');
        s.className = 'star';
        const size = Math.random() * 2.5 + 1;
        s.style.cssText = `width:${size}px;height:${size}px;top:${Math.random()*100}%;left:${Math.random()*100}%;--d:${(Math.random()*4+2).toFixed(1)}s;--o:${(Math.random()*0.6+0.2).toFixed(2)};animation-delay:${(Math.random()*5).toFixed(1)}s`;
        container.appendChild(s);
    }

    // Password toggle
    function togglePw(inputId, iconId, btnId) {
        const input = document.getElementById(inputId);
        const ico   = document.getElementById(iconId);
        const btn   = document.getElementById(btnId);
        const show  = input.type === 'password';
        input.type      = show ? 'text' : 'password';
        ico.className   = show ? 'bi bi-eye' : 'bi bi-eye-slash';
        btn.classList.toggle('visible', show);
    }
</script>
</body>
</html>
