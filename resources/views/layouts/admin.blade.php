<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Reymoto Admin — Back-Office')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/reymoto.css') }}">
</head>
<body>
    @php $currentUser = auth()->user(); @endphp
    <div class="admin-shell">
        <aside class="admin-sidebar">
            <div>
                <a href="{{ route('admin.units.index') }}" class="admin-brand-card">
                    <img src="{{ asset('images/reymoto/logo-nav.png') }}" alt="Reymoto">
                    <span>Reymoto Admin</span>
                </a>

                <nav class="admin-nav">
                    @if($currentUser->isOwner() || $currentUser->can_manage_units)
                    <a href="{{ route('admin.units.index') }}" class="admin-nav-link {{ request()->routeIs('admin.units.*') ? 'active' : '' }}">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18.5" cy="17.5" r="3.5"/><circle cx="5.5" cy="17.5" r="3.5"/><circle cx="15" cy="5" r="1"/><path d="M12 17.5V14l-3-3 4-3 2 3h2"/></svg>
                        Unit &amp; Stok
                    </a>
                    @endif

                    @if($currentUser->isOwner() || $currentUser->can_manage_transactions)
                    <a href="{{ route('admin.transactions.index') }}" class="admin-nav-link {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>
                        Pesanan &amp; Transaksi
                    </a>
                    @endif

                    @if($currentUser->isOwner())
                    <a href="{{ route('admin.users.index') }}" class="admin-nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        Pengguna
                    </a>
                    @endif

                    @if($currentUser->canViewFinance())
                    <a href="{{ route('admin.reports.index') }}" class="admin-nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                        Laporan &amp; Keuangan
                    </a>
                    @endif

                    <a href="{{ route('home') }}" target="_blank" class="admin-nav-link" style="margin-top: 8px; border-top: 1px solid var(--surface-subtle); padding-top: 14px;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        Lihat Katalog Publik
                    </a>
                </nav>
            </div>

            <div style="border-top: 1px solid var(--surface-subtle); padding-top: 12px;">
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="admin-nav-link w-full" style="border: 0; background: none; cursor: pointer; text-align: left;">
                        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                        Keluar
                    </button>
                </form>
            </div>
        </aside>

        <div class="admin-main">
            <header class="admin-topbar">
                <div style="font-size: 11.5px; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted); font-weight: 600;">
                    ADMIN PANEL <span style="margin: 0 6px;">/</span> <span style="color: var(--text); font-weight: 700;">REYMOTO BACK-OFFICE</span>
                </div>
                <div class="flex items-center gap-3">
                    <span class="pill-badge" style="text-transform: none; letter-spacing: 0; font-size: 12px;">
                        <span class="dot dot-red"></span>
                        {{ $currentUser->isOwner() ? 'Pemilik / Super Admin' : 'Admin Operasional' }}
                    </span>
                    <span class="admin-avatar-btn" title="{{ $currentUser->name }}">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                    </span>
                </div>
            </header>

            <div class="admin-content">
                @if(session('success'))
                    <div class="alert alert-success" id="flashSuccess">
                        <span style="width: 24px; height: 24px; border-radius: 999px; background: #fef2f2; color: var(--red); display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span style="flex: 1;"><strong>Status Tersinkron:</strong> {{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" style="border: 0; background: none; color: var(--text-muted); cursor: pointer; font-size: 16px;">&times;</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-error">{{ session('error') }}</div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
