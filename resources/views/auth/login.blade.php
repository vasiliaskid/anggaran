<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Sistem Kebutuhan Anggaran Daerah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f4f7fb;
            background-image:
                radial-gradient(at 12% 15%, rgba(29, 78, 216, 0.09) 0px, transparent 48%),
                radial-gradient(at 88% 85%, rgba(14, 165, 233, 0.10) 0px, transparent 48%);
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-shell {
            width: 100%;
            max-width: 920px;
            background: #ffffff;
            border-radius: 22px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
            display: grid;
            grid-template-columns: 1.05fr 1fr;
            overflow: hidden;
        }
        .login-banner {
            background: linear-gradient(145deg, #175cd3 0%, #1e40af 52%, #0f172a 100%);
            color: #ffffff;
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
        }
        .login-banner::before {
            content: '';
            position: absolute;
            right: -60px;
            top: -60px;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.28), transparent 70%);
        }
        .login-banner::after {
            content: '';
            position: absolute;
            left: -50px;
            bottom: -70px;
            width: 220px;
            height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(250, 204, 21, 0.18), transparent 70%);
        }
        .banner-top, .banner-bottom {
            position: relative;
            z-index: 1;
        }
        .brand-lockup {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            padding: 8px 14px;
            border-radius: 12px;
            backdrop-filter: blur(8px);
        }
        .brand-lockup .brand-name {
            font-weight: 800;
            font-size: 1.05rem;
            letter-spacing: 0.03em;
        }
        .banner-title {
            margin: 28px 0 12px;
            font-size: 1.65rem;
            font-weight: 800;
            line-height: 1.3;
        }
        .banner-desc {
            margin: 0;
            font-size: 0.9rem;
            color: rgba(255, 255, 255, 0.82);
            line-height: 1.6;
        }
        .banner-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 24px;
        }
        .banner-pill {
            font-size: 0.75rem;
            font-weight: 600;
            padding: 5px 11px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.16);
        }
        .banner-bottom {
            font-size: 0.78rem;
            color: rgba(255, 255, 255, 0.7);
            margin-top: 32px;
        }
        .login-form-pane {
            padding: 44px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .form-header {
            margin-bottom: 26px;
        }
        .form-header .kab-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.73rem;
            font-weight: 700;
            color: #175cd3;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 10px;
        }
        .form-header h1 {
            margin: 0;
            font-size: 1.4rem;
            font-weight: 800;
            color: #0f172a;
        }
        .form-header p {
            margin: 6px 0 0;
            font-size: 0.86rem;
            color: #64748b;
        }
        .alert-error {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            padding: 10px 13px;
            border-radius: 10px;
            font-size: 0.84rem;
            font-weight: 500;
            margin-bottom: 18px;
        }
        .field {
            margin-bottom: 16px;
        }
        .field label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #334155;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
            display: flex;
            align-items: center;
        }
        .input-wrap .icon-left {
            position: absolute;
            left: 13px;
            color: #94a3b8;
            display: flex;
            pointer-events: none;
        }
        .input-wrap input {
            width: 100%;
            padding: 11px 40px 11px 40px;
            border: 1px solid #cbd5e1;
            border-radius: 11px;
            font-size: 0.9rem;
            font-family: inherit;
            color: #0f172a;
            background: #f8fafc;
            outline: none;
            transition: border-color 0.15s, background 0.15s, box-shadow 0.15s;
        }
        .input-wrap input:focus {
            background: #ffffff;
            border-color: #175cd3;
            box-shadow: 0 0 0 3.5px rgba(23, 92, 211, 0.12);
        }
        .toggle-pw {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            color: #64748b;
            cursor: pointer;
            padding: 4px;
            display: flex;
            border-radius: 6px;
        }
        .toggle-pw:hover { color: #0f172a; }
        .remember-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 20px;
            font-size: 0.83rem;
            color: #475569;
        }
        .remember-row label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 500;
        }
        .btn-login {
            width: 100%;
            padding: 12px 16px;
            background: linear-gradient(135deg, #175cd3 0%, #1d4ed8 100%);
            color: #ffffff;
            border: none;
            border-radius: 11px;
            font-family: inherit;
            font-size: 0.92rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(23, 92, 211, 0.24);
            transition: transform 0.1s, box-shadow 0.15s, filter 0.15s;
        }
        .btn-login:hover {
            filter: brightness(1.04);
            box-shadow: 0 8px 20px rgba(23, 92, 211, 0.3);
        }
        .btn-login:active { transform: translateY(1px); }
        .mobile-brand {
            display: none;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #f1f5f9;
        }
        .mobile-brand .mb-name {
            font-weight: 800;
            font-size: 1.08rem;
            color: #0f172a;
            display: block;
            line-height: 1.1;
        }
        .mobile-brand .mb-sub {
            font-size: 0.68rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        @media (max-width: 760px) {
            body { padding: 14px; }
            .login-shell { grid-template-columns: 1fr; max-width: 430px; border-radius: 18px; }
            .login-banner { display: none; }
            .mobile-brand { display: flex; }
            .login-form-pane { padding: 26px 22px; }
            .form-header h1 { font-size: 1.25rem; }
            .input-wrap input { font-size: 16px; }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="login-banner">
            <div class="banner-top">
                <div class="brand-lockup">
                    <svg width="26" height="26" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M5 10.5L15.5 4L23 8.5L12.5 15L5 10.5Z" fill="#38BDF8"/>
                        <path d="M9 17L20.5 10L27 14L15.5 21L9 17Z" fill="#FACC15"/>
                        <path d="M5 22.5L16.5 15.5L24 20L12.5 27L5 22.5Z" fill="#FFFFFF"/>
                    </svg>
                    <span class="brand-name">SIANGGAR</span>
                </div>
                <h2 class="banner-title">Sistem Informasi Kebutuhan Anggaran Daerah</h2>
                <p class="banner-desc">
                    Pengolahan dan penyusunan dokumen penjabaran anggaran pendapatan dan belanja daerah secara terintegrasi, rapi, dan terstandar.
                </p>
                <div class="banner-pills">
                    <span class="banner-pill">Pemerintah Kabupaten Sragen</span>
                    <span class="banner-pill">Penjabaran APBD</span>
                </div>
            </div>
            <div class="banner-bottom">
                &copy; {{ date('Y') }} Badan Pengelolaan Keuangan dan Pendapatan Daerah
            </div>
        </div>

        <div class="login-form-pane">
            <div class="mobile-brand">
                <svg width="28" height="28" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 10.5L15.5 3.5L23.5 8.5L12 15.5L4 10.5Z" fill="#0EA5E9"/>
                    <path d="M8.5 17L20.5 9.8L27.5 14L15.5 21.2L8.5 17Z" fill="#EAB308"/>
                    <path d="M4 23L16 15.8L24 20.5L12 27.8L4 23Z" fill="#175CD3"/>
                </svg>
                <div>
                    <span class="mb-name">SIANGGAR</span>
                    <span class="mb-sub">Pemerintah Kabupaten Sragen</span>
                </div>
            </div>
            <div class="form-header">
                <span class="kab-badge">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    Kabupaten Sragen
                </span>
                <h1>Selamat Datang</h1>
                <p>Masukkan Username atau NIP beserta kata sandi Anda</p>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div class="field">
                    <label for="username">Username / NIP</label>
                    <div class="input-wrap">
                        <span class="icon-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </span>
                        <input type="text" id="username" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" placeholder="Masukkan Username atau NIP">
                    </div>
                </div>

                <div class="field">
                    <label for="password">Kata Sandi</label>
                    <div class="input-wrap">
                        <span class="icon-left">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </span>
                        <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
                        <button type="button" class="toggle-pw" id="togglePw" title="Tampilkan/Sembunyikan Kata Sandi">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <div class="remember-row">
                    <label>
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="btn-login">Masuk ke Aplikasi</button>
            </form>
        </div>
    </div>

    <script>
        const pwInput = document.getElementById('password');
        const togglePw = document.getElementById('togglePw');
        togglePw.addEventListener('click', () => {
            pwInput.type = pwInput.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>
