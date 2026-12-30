<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk ke Panel Admin — Reymoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/reymoto.css') }}">
</head>
<body style="min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px; background: var(--bg);">
    <main style="width: 100%; max-width: 416px;">
        <div class="card card-pad" style="padding: 32px 28px; box-shadow: var(--shadow-sm);">
            <div style="text-align: center; margin-bottom: 24px;">
                <div style="width: 128px; height: 64px; border-radius: 12px; background: #000; margin: 0 auto 14px; display: flex; align-items: center; justify-content: center; padding: 10px;">
                    <img src="{{ asset('images/reymoto/logo-emblem.png') }}" alt="Reymoto Logo" style="height: 100%; width: auto; object-fit: contain;">
                </div>
                <div class="mb-2">
                    <span class="pill-badge" style="font-size: 10.5px;">
                        <span class="dot dot-red" style="width: 6px; height: 6px;"></span>
                        HQ JAKARTA BACK-OFFICE
                    </span>
                </div>
                <h1 style="margin: 6px 0 4px; font-size: 24px; font-weight: 700; letter-spacing: -0.02em;">Masuk ke Panel Admin</h1>
                <p class="text-muted" style="margin: 0; font-size: 13px;">Masukkan kredensial akun pengelola resmi Reymoto</p>
            </div>

            @if($errors->any())
                <div class="alert alert-error" style="padding: 12px 14px; border: 0; background: var(--red-soft);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="flex-shrink: 0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    <span style="font-size: 12.5px; line-height: 1.45;">{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label class="form-label" for="email">Username</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control form-input-muted" placeholder="owner@reymoto.id" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 22px;">
                    <label class="form-label" for="password">
                        <span>Password</span>
                        <span class="text-muted" style="font-size: 11px; font-weight: 500;">Lupa sandi?</span>
                    </label>
                    <div style="position: relative;">
                        <input type="password" id="password" name="password" class="form-control form-input-muted" style="padding-right: 44px;" placeholder="Masukkan password" required>
                        <button type="button" onclick="togglePass()" aria-label="Tampilkan password" style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); border: 0; background: none; color: var(--text-muted); cursor: pointer; padding: 4px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark w-full btn-lg" style="background: var(--text-dark); letter-spacing: 0.06em; text-transform: uppercase; font-size: 12.5px;">
                    MASUK &rarr;
                </button>
            </form>

            <div style="margin-top: 22px; padding: 14px 12px; background: rgba(243,243,245,0.65); border-radius: 8px; text-align: center;">
                <div class="fw-600" style="font-size: 11.5px; color: var(--text); margin-bottom: 2px;">
                    Terenkripsi 256-bit
                </div>
                <div class="text-muted" style="font-size: 11px; line-height: 1.5;">
                    Akses terbatas hanya untuk staf &amp; pemilik showroom Reymoto Jakarta.
                </div>
            </div>

            <div style="margin-top: 14px; padding: 10px 12px; border: 1px dashed var(--surface-border); border-radius: 8px; font-size: 11px; color: var(--text-muted); text-align: center;">
                Demo akun: <strong>owner@reymoto.id</strong> / <strong>password123</strong><br>
                atau <strong>dimas.admin@reymoto.id</strong> / <strong>password123</strong>
            </div>
        </div>

        <div style="text-align: center; margin-top: 16px;">
            <a href="{{ route('home') }}" class="text-muted" style="font-size: 12.5px;">&larr; Kembali ke Katalog Publik Reymoto</a>
        </div>
    </main>

    <script>
        function togglePass() {
            const el = document.getElementById('password');
            el.type = el.type === 'password' ? 'text' : 'password';
        }
    </script>
</body>
</html>
