<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Kegiatan Pencegahan HIV</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --primary:      #1a56db;
            --primary-dark: #1e429f;
            --primary-light:#ebf0ff;
            --accent:       #0ea5e9;
            --bg:           #f0f4ff;
            --text:         #1e293b;
            --text-muted:   #64748b;
            --border:       #e2e8f0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: stretch;
        }

        /* ── LEFT PANEL ── */
        .left-panel {
            width: 55%;
            background: linear-gradient(145deg, #0f2167 0%, #1a56db 60%, #0ea5e9 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            padding: 60px 64px;
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi lingkaran */
        .left-panel::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            top: -100px; right: -100px;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            width: 300px; height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
            bottom: -80px; left: -80px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 64px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 48px; height: 48px;
            background: rgba(255,255,255,0.15);
            border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px; color: white;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.2);
        }

        .brand-name {
            font-size: 15px;
            font-weight: 700;
            color: white;
            line-height: 1.3;
        }

        .brand-name span {
            display: block;
            font-size: 11px;
            font-weight: 500;
            color: rgba(255,255,255,0.6);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .left-content {
            position: relative;
            z-index: 1;
        }

        .left-content h1 {
            font-size: 38px;
            font-weight: 800;
            color: white;
            line-height: 1.2;
            margin-bottom: 20px;
            letter-spacing: -0.02em;
        }

        .left-content h1 em {
            font-style: normal;
            color: #7dd3fc;
        }

        .left-content p {
            font-size: 15px;
            color: rgba(255,255,255,0.65);
            line-height: 1.7;
            max-width: 380px;
            margin-bottom: 48px;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .feature-icon {
            width: 36px; height: 36px;
            background: rgba(255,255,255,0.1);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; color: #7dd3fc;
            flex-shrink: 0;
            border: 1px solid rgba(255,255,255,0.1);
        }

        .feature-text {
            font-size: 13.5px;
            color: rgba(255,255,255,0.75);
            font-weight: 500;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 48px 56px;
            background: white;
        }

        .login-box {
            width: 100%;
            max-width: 380px;
        }

        .login-header {
            margin-bottom: 36px;
        }

        .login-header h2 {
            font-size: 26px;
            font-weight: 800;
            color: var(--text);
            letter-spacing: -0.02em;
            margin-bottom: 8px;
        }

        .login-header p {
            font-size: 13.5px;
            color: var(--text-muted);
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 7px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
            pointer-events: none;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            font-size: 13.5px;
            font-family: inherit;
            color: var(--text);
            background: #fafbff;
            transition: border-color 0.2s, box-shadow 0.2s;
            outline: none;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
            background: white;
        }

        .form-control::placeholder { color: #b0bec5; }

        /* Toggle password */
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            font-size: 15px;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
        }

        .toggle-password:hover { color: var(--primary); }

        /* Error */
        .error-msg {
            font-size: 12px;
            color: #dc2626;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Alert */
        .alert-status {
            padding: 10px 14px;
            border-radius: 8px;
            background: #dcfce7;
            color: #15803d;
            font-size: 13px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Remember & Forgot */
        .form-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--text-muted);
            cursor: pointer;
        }

        .remember-label input {
            width: 15px; height: 15px;
            accent-color: var(--primary);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 13px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-link:hover { color: var(--primary-dark); }

        /* Submit button */
        .btn-login {
            width: 100%;
            padding: 13px;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s, transform 0.1s;
            letter-spacing: 0.01em;
        }

        .btn-login:hover { background: var(--primary-dark); }
        .btn-login:active { transform: scale(0.99); }

        .login-footer {
            margin-top: 32px;
            text-align: center;
            font-size: 12px;
            color: var(--text-muted);
        }

        /* Animasi masuk */
        .login-box {
            animation: fadeUp 0.5s cubic-bezier(0.4,0,0.2,1);
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { flex-direction: column; }
            .left-panel { width: 100%; padding: 40px 32px; min-height: auto; }
            .left-content h1 { font-size: 26px; }
            .feature-list { display: none; }
            .right-panel { padding: 40px 32px; }
        }
    </style>
</head>
<body>

    {{-- LEFT PANEL --}}
    <div class="left-panel">
        <div class="brand">
            <div class="brand-icon"><i class="bi bi-heart-pulse-fill"></i></div>
            <div class="brand-name">
                Sistem HIV
                <span>Puskesmas Banyudono 1</span>
            </div>
        </div>

        <div class="left-content">
            <h1>Monitoring<br>Kegiatan <em>Pencegahan</em><br>HIV</h1>
            <p>Sistem pendukung keputusan untuk memantau dan mengevaluasi kegiatan pencegahan HIV di wilayah kerja Puskesmas Banyudono 1.</p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-map-fill"></i></div>
                    <span class="feature-text">Visualisasi peta wilayah kerja</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-bar-chart-fill"></i></div>
                    <span class="feature-text">Evaluasi kegiatan dengan metode SAW</span>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="bi bi-file-earmark-bar-graph-fill"></i></div>
                    <span class="feature-text">Laporan realisasi kegiatan per periode</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL --}}
    <div class="right-panel">
        <div class="login-box">

            <div class="login-header">
                <h2>Selamat Datang</h2>
                <p>Masuk ke sistem menggunakan akun yang telah diberikan</p>
            </div>

            {{-- Status Session --}}
            @if (session('status'))
                <div class="alert-status">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <div class="input-wrap">
                        <i class="bi bi-envelope-fill input-icon"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            class="form-control"
                            value="{{ old('email') }}"
                            placeholder="Masukkan email anda"
                            required autofocus autocomplete="username"
                        >
                    </div>
                    @error('email')
                        <div class="error-msg"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan password anda"
                            required autocomplete="current-password"
                            style="padding-right: 42px"
                        >
                        <button type="button" class="toggle-password" onclick="togglePassword()">
                            <i class="bi bi-eye-fill" id="toggle-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-msg"><i class="bi bi-exclamation-circle-fill"></i>{{ $message }}</div>
                    @enderror
                </div>

                {{-- Remember & Forgot --}}
                <div class="form-footer">
                    <label class="remember-label">
                        <input type="checkbox" name="remember">
                        Ingat saya
                    </label>
                    <span style="font-size:13px; color:var(--text-muted)">Hubungi admin jika lupa password</span>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Masuk ke Sistem
                </button>
            </form>

            <div class="login-footer">
                &copy; {{ date('Y') }} Puskesmas Banyudono 1 · Sistem Monitoring HIV
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('toggle-icon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash-fill';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye-fill';
            }
        }
    </script>

</body>
</html>