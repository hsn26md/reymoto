@extends('layouts.admin')

@section('title', 'Kelola Pengguna — Reymoto Admin')

@section('content')
<div class="flex items-start justify-between gap-4 mb-5" style="flex-wrap: wrap;">
    <div>
        <div class="eyebrow" style="margin-bottom: 4px;">SISTEM KONTROL AKSES &bull; LIVE OPERATIONAL</div>
        <h1 style="font-size: 28px; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 4px;">Kelola Pengguna</h1>
        <p class="text-muted" style="margin: 0; font-size: 13.5px;">Pengaturan akun staf internal showroom, penugasan peran, dan batasan hak akses sistem.</p>
    </div>
    <div class="flex items-center gap-2">
        <span class="pill-badge" style="text-transform: none; letter-spacing: 0;">
            <span class="dot dot-green"></span> {{ $stats['total'] }} Akun Terdaftar
        </span>
        <span class="pill-badge" style="text-transform: none; letter-spacing: 0; background: var(--blue-soft); color: var(--blue-text);">
            Role RBAC Aktif
        </span>
    </div>
</div>

<!-- 4 Stats -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px;">
    <div class="card" style="padding: 18px 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">TOTAL STAF</div>
        <div style="font-size: 24px; font-weight: 700; margin: 6px 0 8px;">{{ $stats['total'] }} <span class="text-muted" style="font-size: 12px; font-weight: 400;">Personel</span></div>
        <div style="height: 4px; border-radius: 4px; background: var(--text);"></div>
    </div>
    <div class="card" style="padding: 18px 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">AKSES PENUH (PEMILIK)</div>
        <div style="font-size: 24px; font-weight: 700; margin: 6px 0 8px;">{{ $stats['owner'] }} <span class="text-muted" style="font-size: 12px; font-weight: 400;">Pemilik Showroom</span></div>
        <div style="height: 4px; border-radius: 4px; background: var(--surface-muted); overflow: hidden;"><div style="width: 35%; height: 100%; background: var(--red);"></div></div>
    </div>
    <div class="card" style="padding: 18px 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">ADMIN OPERASIONAL</div>
        <div style="font-size: 24px; font-weight: 700; margin: 6px 0 8px;">{{ $stats['admin'] }} <span class="text-muted" style="font-size: 12px; font-weight: 400;">Kasir / Unit</span></div>
        <div style="height: 4px; border-radius: 4px; background: var(--surface-muted); overflow: hidden;"><div style="width: 65%; height: 100%; background: #2563eb;"></div></div>
    </div>
    <div class="card" style="padding: 18px 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">STATUS AKUN AKTIF</div>
        <div style="font-size: 24px; font-weight: 700; margin: 6px 0 8px; color: var(--green-text);">{{ $stats['active_percent'] }}% <span class="text-muted" style="font-size: 12px; font-weight: 400;">{{ $stats['active'] }} dari {{ $stats['total'] }} aktif</span></div>
        <div style="height: 4px; border-radius: 4px; background: var(--surface-muted); overflow: hidden;"><div style="width: {{ $stats['active_percent'] }}%; height: 100%; background: var(--green);"></div></div>
    </div>
</div>

<!-- Toolbar -->
<form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center justify-between gap-3 mb-4" style="flex-wrap: wrap;">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="q" value="{{ $search }}" class="input-search" style="flex: 1; max-width: 380px;" placeholder="Cari staf / admin...">
    <div class="flex items-center gap-3" style="flex-wrap: wrap;">
        <div class="seg-tabs">
            <a href="{{ route('admin.users.index', ['status' => 'semua', 'q' => $search]) }}" class="seg-tab {{ $status === 'semua' ? 'active' : '' }}">Semua ({{ $stats['total'] }})</a>
            <a href="{{ route('admin.users.index', ['status' => 'aktif', 'q' => $search]) }}" class="seg-tab {{ $status === 'aktif' ? 'active' : '' }}">Aktif ({{ $stats['active'] }})</a>
            <a href="{{ route('admin.users.index', ['status' => 'suspended', 'q' => $search]) }}" class="seg-tab {{ $status === 'suspended' ? 'active' : '' }}">Suspended ({{ $stats['suspended'] }})</a>
        </div>
        <button type="button" class="btn btn-dark" onclick="openAddUserModal()">+ Tambah Pengguna</button>
    </div>
</form>

<!-- Table -->
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Username</th>
                <th>Peran</th>
                <th>Hak Akses</th>
                <th>Status Akun</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $u)
                <tr>
                    <td>
                        <div class="flex items-center gap-3">
                            <span class="avatar-circle {{ $u->isOwner() ? 'dark' : '' }}">{{ $u->initials }}</span>
                            <div>
                                <strong style="display: block; font-size: 13.5px;">{{ $u->name }}</strong>
                                <span class="text-muted" style="font-size: 11px;">Ditambahkan {{ $u->joined_at?->format('d M Y') ?? $u->created_at?->format('d M Y') }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <code style="background: var(--surface-subtle); padding: 4px 9px; border-radius: 6px; font-size: 12px;">{{ $u->email }}</code>
                    </td>
                    <td>
                        @if($u->isOwner())
                            <span class="status-badge" style="background: var(--text); color: #fff;">PEMILIK</span>
                        @else
                            <span class="status-badge status-terjual">ADMIN</span>
                        @endif
                    </td>
                    <td>
                        @if($u->isOwner())
                            <strong class="text-red" style="font-size: 12px;">Semua Akses (Penuh)</strong>
                        @else
                            <div class="flex gap-2" style="flex-wrap: wrap;">
                                @if($u->can_manage_units)<span class="pill-badge" style="text-transform: none; letter-spacing: 0; font-size: 11px;">Kelola Unit</span>@endif
                                @if($u->can_manage_transactions)<span class="pill-badge" style="text-transform: none; letter-spacing: 0; font-size: 11px;">Kelola Transaksi</span>@endif
                                @if($u->can_view_finance)<span class="pill-badge" style="text-transform: none; letter-spacing: 0; font-size: 11px; background: var(--blue-soft); color: var(--blue-text);">Keuangan</span>@endif
                            </div>
                        @endif
                    </td>
                    <td>
                        <form action="{{ route('admin.users.toggle', $u) }}" method="POST" class="flex items-center gap-2">
                            @csrf
                            <button type="submit" class="toggle-btn {{ $u->is_active ? 'on' : '' }}" title="Toggle status"></button>
                            <span class="{{ $u->is_active ? 'text-green' : 'text-muted' }} fw-600" style="font-size: 12px;">{{ $u->is_active ? 'Aktif' : 'Non-aktif' }}</span>
                        </form>
                    </td>
                    <td style="text-align: right;">
                        <div class="flex items-center gap-2" style="justify-content: flex-end;">
                            <button type="button" class="btn btn-subtle btn-sm"
                                    onclick="openEditUserModal({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}', '{{ $u->role }}', {{ $u->can_manage_units ? 'true' : 'false' }}, {{ $u->can_manage_transactions ? 'true' : 'false' }}, {{ $u->can_view_finance ? 'true' : 'false' }})">
                                Ubah
                            </button>
                            @if(!$u->isOwner() && $u->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $u) }}" method="POST" onsubmit="return confirm('Hapus pengguna {{ $u->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger-soft btn-sm">Hapus</button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="flex items-center justify-between" style="padding: 12px 16px; border-top: 1px solid var(--surface-subtle); font-size: 12px; color: var(--text-muted);">
        <span class="flex items-center gap-2"><span class="dot dot-green"></span> Akses audit trail diperbarui secara real-time ke log server pusat.</span>
        <span>Menampilkan {{ $users->count() }} entri pengguna sistem</span>
    </div>
</div>

<!-- Tambah Pengguna Baru Modal (Figma node 46:4280) -->
<div id="addUserModal" class="modal-backdrop" onclick="if(event.target===this) closeAddUserModal()">
    <div class="modal-box">
        <button type="button" class="modal-close" onclick="closeAddUserModal()">&times;</button>
        <div class="flex items-center gap-3 mb-4">
            <span style="width: 38px; height: 38px; border-radius: 10px; background: var(--red-soft); color: var(--red); display: inline-flex; align-items: center; justify-content: center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
            </span>
            <div>
                <h2 style="margin: 0; font-size: 19px; font-weight: 700;">Tambah Pengguna Baru</h2>
                <div class="text-muted" style="font-size: 12px;">Buat kredensial login dan tentukan wewenang staf</div>
            </div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control form-input-muted" placeholder="Masukkan nama staf" required>
            </div>
            <div class="form-group">
                <label class="form-label">Username / Email Showroom</label>
                <input type="email" name="email" class="form-control form-input-muted" placeholder="staf@reymoto.id" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control form-input-muted" placeholder="Buat kata sandi aman" required minlength="6">
            </div>

            <div class="form-group">
                <label class="form-label">Tingkat Peran</label>
                <div class="spec-grid-2">
                    <label class="card flex items-start gap-2" style="padding: 10px 12px; cursor: pointer;">
                        <input type="radio" name="role" value="admin" checked>
                        <div>
                            <strong style="font-size: 13px;">Admin</strong>
                            <div class="text-muted" style="font-size: 11px;">Operasional harian</div>
                        </div>
                    </label>
                    <label class="card flex items-start gap-2" style="padding: 10px 12px; cursor: pointer;">
                        <input type="radio" name="role" value="pemilik">
                        <div>
                            <strong style="font-size: 13px;">Pemilik</strong>
                            <div class="text-muted" style="font-size: 11px;">Akses menyeluruh</div>
                        </div>
                    </label>
                </div>
            </div>

            <div style="background: var(--surface-subtle); border-radius: 10px; padding: 14px; margin-bottom: 18px;">
                <div class="flex items-center justify-between mb-2">
                    <strong style="font-size: 11px; letter-spacing: 0.05em;">HAK AKSES PENGGUNA</strong>
                    <span class="text-muted" style="font-size: 11px;">Pilih batasan modul</span>
                </div>
                <label class="card flex items-start gap-2 mb-2" style="padding: 10px 12px; cursor: pointer;">
                    <input type="checkbox" name="can_manage_units" value="1" checked>
                    <div>
                        <strong style="font-size: 12.5px;">Kelola Unit &amp; Stok</strong>
                        <div class="text-muted" style="font-size: 11px;">Tambah, ubah data, upload dokumen STNK/BPKB</div>
                    </div>
                </label>
                <label class="card flex items-start gap-2 mb-2" style="padding: 10px 12px; cursor: pointer;">
                    <input type="checkbox" name="can_manage_transactions" value="1" checked>
                    <div>
                        <strong style="font-size: 12.5px;">Kelola Transaksi &amp; Pemesanan</strong>
                        <div class="text-muted" style="font-size: 11px;">Konfirmasi booking, verifikasi bayar, batalkan pesanan</div>
                    </div>
                </label>
                <label class="card flex items-start gap-2" style="padding: 10px 12px; cursor: pointer;">
                    <input type="checkbox" name="can_view_finance" value="1">
                    <div>
                        <strong style="font-size: 12.5px;">Lihat Data Keuangan &amp; Laporan Profit <span class="status-badge status-dibatalkan" style="font-size: 9px; padding: 1px 5px;">RESTRICTED</span></strong>
                        <div class="text-muted" style="font-size: 11px;">Hanya tingkat Pemilik / Pengawas Finansial Showroom</div>
                    </div>
                </label>
            </div>

            <div class="flex gap-2 justify-between">
                <button type="button" class="btn btn-white" style="flex: 1;" onclick="closeAddUserModal()">Batal</button>
                <button type="submit" class="btn btn-dark" style="flex: 1.5;">&#10003; Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div id="editUserModal" class="modal-backdrop" onclick="if(event.target===this) closeEditUserModal()">
    <div class="modal-box">
        <button type="button" class="modal-close" onclick="closeEditUserModal()">&times;</button>
        <h2 style="margin: 0 0 14px; font-size: 19px; font-weight: 700;">Ubah Pengguna</h2>
        <form id="editUserForm" method="POST" action="">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="euName" class="form-control form-input-muted" required>
            </div>
            <div class="form-group">
                <label class="form-label">Email Showroom</label>
                <input type="email" name="email" id="euEmail" class="form-control form-input-muted" required>
            </div>
            <div class="form-group">
                <label class="form-label">Password Baru (opsional)</label>
                <input type="password" name="password" class="form-control form-input-muted" placeholder="Kosongkan jika tidak diganti">
            </div>
            <div class="form-group">
                <label class="form-label">Tingkat Peran</label>
                <select name="role" id="euRole" class="form-control form-input-muted">
                    <option value="admin">Admin</option>
                    <option value="pemilik">Pemilik</option>
                </select>
            </div>
            <div class="flex-col gap-2 mb-4" style="font-size: 13px;">
                <label class="flex items-center gap-2"><input type="checkbox" name="can_manage_units" id="euUnits" value="1"> Kelola Unit &amp; Stok</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="can_manage_transactions" id="euTx" value="1"> Kelola Transaksi &amp; Pemesanan</label>
                <label class="flex items-center gap-2"><input type="checkbox" name="can_view_finance" id="euFinance" value="1"> Lihat Data Keuangan &amp; Profit</label>
            </div>
            <div class="flex gap-2">
                <button type="button" class="btn btn-white" style="flex: 1;" onclick="closeEditUserModal()">Batal</button>
                <button type="submit" class="btn btn-dark" style="flex: 1.5;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddUserModal() { document.getElementById('addUserModal').classList.add('open'); }
    function closeAddUserModal() { document.getElementById('addUserModal').classList.remove('open'); }
    function openEditUserModal(id, name, email, role, units, tx, finance) {
        document.getElementById('editUserForm').action = "{{ url('/admin/pengguna') }}/" + id;
        document.getElementById('euName').value = name;
        document.getElementById('euEmail').value = email;
        document.getElementById('euRole').value = role;
        document.getElementById('euUnits').checked = units;
        document.getElementById('euTx').checked = tx;
        document.getElementById('euFinance').checked = finance;
        document.getElementById('editUserModal').classList.add('open');
    }
    function closeEditUserModal() { document.getElementById('editUserModal').classList.remove('open'); }
</script>
@endpush
