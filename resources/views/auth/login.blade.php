<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Laundry pro</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #0c4a6e 0%, #0369a1 50%, #0c4a6e 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .bg-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.15;
            animation: float 8s ease-in-out infinite;
        }
        .bg-blob-1 { width: 400px; height: 400px; background: #38bdf8; top: -100px; left: -100px; animation-delay: 0s; }
        .bg-blob-2 { width: 300px; height: 300px; background: #7dd3fc; bottom: -80px; right: -80px; animation-delay: 3s; }
        .bg-blob-3 { width: 200px; height: 200px; background: #0ea5e9; top: 50%; left: 60%; animation-delay: 5s; }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            33%       { transform: translate(20px, -20px) scale(1.05); }
            66%       { transform: translate(-10px, 10px) scale(0.95); }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 24px;
            padding: 48px 40px;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
        }

        .brand { text-align: center; margin-bottom: 36px; }
        .brand-icon {
            width: 64px; height: 64px;
            background: linear-gradient(135deg, #0284c7, #38bdf8);
            border-radius: 18px;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 28px; color: white;
            margin-bottom: 16px;
            box-shadow: 0 8px 24px rgba(2, 132, 199, 0.45);
        }
        .brand-name { font-size: 26px; font-weight: 800; color: white; }
        .brand-sub  { font-size: 14px; color: #94a3b8; margin-top: 4px; }

        .form-label { color: #cbd5e1; font-size: 13px; font-weight: 600; margin-bottom: 6px; }

        .form-control {
            background: rgba(255,255,255,0.07) !important;
            border: 1.5px solid rgba(255,255,255,0.12) !important;
            color: white !important;
            border-radius: 12px !important;
            padding: 12px 16px !important;
            font-family: 'Inter', sans-serif;
            font-size: 14px !important;
            transition: all 0.2s !important;
        }
        .form-control::placeholder { color: #475569 !important; }
        .form-control:focus {
            border-color: #38bdf8 !important;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.25) !important;
            background: rgba(255,255,255,0.1) !important;
        }

        .input-group-text {
            background: rgba(255,255,255,0.07) !important;
            border: 1.5px solid rgba(255,255,255,0.12) !important;
            border-right: none !important;
            color: #64748b !important;
            border-radius: 12px 0 0 12px !important;
        }
        .input-group .form-control { border-left: none !important; border-radius: 0 12px 12px 0 !important; }

        .btn-login {
            width: 100%;
            padding: 13px;
            background: linear-gradient(135deg, #0284c7, #38bdf8);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            font-weight: 700;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
        }
        .btn-login:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(2, 132, 199, 0.45);
        }

        .alert {
            background: rgba(239,68,68,0.15) !important;
            border: 1px solid rgba(239,68,68,0.3) !important;
            color: #fca5a5 !important;
            border-radius: 12px !important;
            font-size: 13px !important;
        }

        .demo-accounts {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.06);
            border-radius: 12px;
            padding: 16px;
            margin-top: 24px;
        }
        .demo-accounts h6 { color: #64748b; font-size: 11px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 12px; }
        .demo-item {
            display: flex; justify-content: space-between; align-items: center;
            padding: 6px 0;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            cursor: pointer;
            border-radius: 6px;
        }
        .demo-item:last-child { border-bottom: none; }
        .demo-item:hover { background: rgba(255,255,255,0.04); padding: 6px 8px; }
        .demo-role { font-size: 12px; font-weight: 700; color: #e2e8f0; }
        .demo-cred { font-size: 11px; color: #475569; font-family: monospace; }
    </style>
</head>
<body>
    <div class="bg-blob bg-blob-1"></div>
    <div class="bg-blob bg-blob-2"></div>
    <div class="bg-blob bg-blob-3"></div>

    <div class="login-card">
        <div class="brand">
            <div class="brand-icon"><img src="{{ asset('images/laundry.png') }}" alt="Logo" style="width:40px;height:40px;object-fit:contain;"></div>
            <div class="brand-name">Laundryer</div>
            <div class="brand-sub">We Laundry You Relax</div>
        </div>

        @if($errors->any())
        <div class="alert mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ $errors->first() }}
        </div>
        @endif

        @if(session('error'))
        <div class="alert mb-3" role="alert">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ session('error') }}
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" class="form-control" id="username" name="username"
                        placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                </div>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" class="form-control" id="password" name="password"
                        placeholder="Masukkan password" required>
                </div>
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-arrow-right-circle me-2"></i>Masuk ke Sistem
            </button>
        </form>
<!-- 
        <div class="demo-accounts">
            <h6>Akun Demo</h6>
            <div class="demo-item" onclick="fillLogin('admin','admin123')">
                <span class="demo-role" style="color:#fbbf24;"><i class="bi bi-shield-fill me-1"></i>Admin</span>
                <span class="demo-cred">admin / admin123</span>
            </div>
            <div class="demo-item" onclick="fillLogin('operator1','operator123')">
                <span class="demo-role" style="color:#4ade80;"><i class="bi bi-person-badge me-1"></i>Operator</span>
                <span class="demo-cred">operator1 / operator123</span>
            </div>
            <div class="demo-item" onclick="fillLogin('pimpinan','pimpinan123')">
                <span class="demo-role" style="color:#f472b6;"><i class="bi bi-bar-chart-fill me-1"></i>Pimpinan</span>
                <span class="demo-cred">pimpinan / pimpinan123</span>
            </div>
        </div> -->
    </div>

    <script>
    function fillLogin(user, pass) {
        document.getElementById('username').value = user;
        document.getElementById('password').value = pass;
    }
    </script>
</body>
</html>
