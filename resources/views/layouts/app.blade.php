<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reymoto — Katalog Resmi Motor Bekas Terpercaya Jakarta')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/reymoto.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="brand-link">
                <span class="brand-logo-box">
                    <img src="{{ asset('images/reymoto/logo-nav.png') }}" alt="Reymoto Logo">
                </span>
                <span>Reymoto</span>
            </a>

            <nav class="nav-links">
                <a href="{{ route('home') }}#katalog" class="{{ request()->routeIs('home') || request()->routeIs('motor.show') ? 'active' : '' }}">Katalog</a>
                <a href="{{ route('home') }}#cara-memesan">Cara Memesan</a>
                <a href="{{ route('home') }}#faq">FAQ</a>
                <a href="{{ route('home') }}#kontak">Kontak</a>
            </nav>

            <div class="nav-actions">
                <button type="button" class="btn btn-dark btn-sm" style="padding: 10px 18px;" onclick="openContactModal()">
                    Hubungi Admin
                </button>
                <a href="{{ route('admin.login') }}" class="admin-avatar-btn" title="Panel Admin Reymoto" aria-label="Panel Admin Reymoto">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </a>
            </div>
        </div>
    </header>

    <main>
        @if(session('error'))
            <div class="container mt-4">
                <div class="alert alert-error">{{ session('error') }}</div>
            </div>
        @endif
        @yield('content')
    </main>

    <footer class="footer" id="kontak">
        <div class="footer-inner">
            <div>
                <a href="{{ route('home') }}" class="brand-link mb-4">
                    <span class="brand-logo-box">
                        <img src="{{ asset('images/reymoto/logo-nav.png') }}" alt="Reymoto Logo">
                    </span>
                    <span>Reymoto</span>
                </a>
                <p class="text-muted" style="font-size: 13px; max-width: 320px; margin: 12px 0 0; line-height: 1.6;">
                    Katalog Resmi Motor Bekas Terpercaya Jakarta. Jaminan unit inspeksi 160 titik dengan dokumen legalitas terverifikasi.
                </p>
            </div>
            <div>
                <div class="footer-title">Navigasi</div>
                <div class="footer-list">
                    <a href="{{ route('home') }}#katalog">Katalog</a>
                    <a href="{{ route('home') }}#cara-memesan">Cara Memesan</a>
                    <a href="{{ route('home') }}#faq">FAQ</a>
                    <a href="javascript:void(0)" onclick="openContactModal()">Kontak</a>
                </div>
            </div>
            <div>
                <div class="footer-title">Bantuan</div>
                <div class="footer-list">
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener">Hubungi via WhatsApp</a>
                    <span>Jakarta Selatan, DKI Jakarta</span>
                    <span>Senin - Minggu, 09:00 - 18:00 WIB</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; {{ date('Y') }} Reymoto. Semua hak cipta dilindungi.</span>
            <span>Jakarta Verified Pre-Owned Motor Marketplace</span>
        </div>
    </footer>

    <!-- Hubungi Admin Modal (Figma node 43:467) -->
    <div id="contactModal" class="modal-backdrop" onclick="if(event.target===this) closeContactModal()">
        <div class="modal-box">
            <button type="button" class="modal-close" onclick="closeContactModal()" aria-label="Tutup">&times;</button>
            <div class="eyebrow mb-2">
                <span class="dot dot-red"></span>
                <span>REYMOTO OFFICIAL DESK</span>
            </div>
            <h2 style="margin: 0 0 4px; font-size: 24px; font-weight: 700; letter-spacing: -0.02em;">Hubungi Admin</h2>
            <p class="text-muted" style="margin: 0 0 18px; font-size: 13px;">Tanya ketersediaan, cek fisik, atau nego via WhatsApp</p>

            @hasSection('contact_unit_preview')
                @yield('contact_unit_preview')
            @elseif(isset($featuredUnit) && $featuredUnit)
                <div class="flex items-center gap-3 mb-4" style="padding: 12px; background: var(--surface-subtle); border-radius: 10px;">
                    <img src="{{ $featuredUnit->image_url }}" alt="{{ $featuredUnit->name }}" style="width: 82px; height: 58px; object-fit: cover; border-radius: 7px; flex-shrink: 0;">
                    <div style="min-width: 0; flex: 1;">
                        <div class="flex items-center justify-between gap-2">
                            <strong style="font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $featuredUnit->name }}</strong>
                            <span class="status-badge status-{{ $featuredUnit->status }}" style="font-size: 9.5px; padding: 2px 7px;">{{ $featuredUnit->status_label }}</span>
                        </div>
                        <div class="text-muted" style="font-size: 11.5px; margin: 2px 0;">{{ $featuredUnit->year }} &bull; {{ $featuredUnit->formatted_odometer }} &bull; {{ $featuredUnit->transmission_short }}</div>
                        <div class="flex items-center gap-2">
                            <strong style="font-size: 14px;">{{ $featuredUnit->formatted_price }}</strong>
                            <span class="dot dot-red" style="width: 5px; height: 5px;"></span>
                        </div>
                    </div>
                </div>
            @endif

            <div class="flex-col gap-2 mb-4" style="font-size: 13px; color: var(--text);">
                <div class="flex items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#e10600" stroke-width="2"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                    <span>Respon cepat oleh admin resmi Reymoto</span>
                </div>
                <div class="flex items-center gap-2">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#e10600" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    <span>Verifikasi langsung plat nomor &amp; surat-surat</span>
                </div>
            </div>

            <form action="{{ route('contact.store') }}" method="POST">
                @csrf
                @hasSection('contact_unit_id')
                    <input type="hidden" name="motorcycle_id" value="@yield('contact_unit_id')">
                @elseif(isset($featuredUnit) && $featuredUnit)
                    <input type="hidden" name="motorcycle_id" value="{{ $featuredUnit->id }}">
                @endif
                <button type="submit" class="btn btn-wa w-full btn-lg">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    Chat via WhatsApp
                </button>
            </form>
            <div style="text-align: center; margin-top: 12px;">
                <button type="button" onclick="closeContactModal()" style="background: none; border: 0; color: var(--text-muted); font-size: 13px; text-decoration: underline; cursor: pointer;">Tutup</button>
            </div>
        </div>
    </div>

    <script>
        function openContactModal() {
            document.getElementById('contactModal').classList.add('open');
        }
        function closeContactModal() {
            document.getElementById('contactModal').classList.remove('open');
        }
        function copyText(text, btn) {
            navigator.clipboard.writeText(text).then(() => {
                if (btn) {
                    const old = btn.innerHTML;
                    btn.innerHTML = 'Disalin!';
                    setTimeout(() => btn.innerHTML = old, 1600);
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
