@extends('layouts.admin')

@section('title', 'Kelola Transaksi & Pemesanan — Reymoto Admin')

@section('content')
<div class="flex items-start justify-between gap-4 mb-5" style="flex-wrap: wrap;">
    <div>
        <div class="flex items-center gap-3">
            <h1 style="font-size: 28px; font-weight: 700; letter-spacing: -0.02em; margin: 0;">Kelola Transaksi &amp; Pemesanan</h1>
            <span class="pill-badge" style="text-transform: none; letter-spacing: 0;">{{ $counts['semua'] }} Transaksi</span>
        </div>
        <p class="text-muted" style="margin: 4px 0 0; font-size: 13.5px;">Daftar reservasi online, pelunasan transfer/QRIS, dan verifikasi faktur serah terima unit pre-owned.</p>
    </div>

    <div class="flex items-center gap-3" style="flex-wrap: wrap;">
        <div class="card flex items-center gap-3" style="padding: 10px 16px;">
            <span style="width: 32px; height: 32px; border-radius: 8px; background: #fef2f2; color: var(--red); display: inline-flex; align-items: center; justify-content: center;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
            </span>
            <div>
                <div class="text-muted" style="font-size: 10.5px;">Total Omset Aktif</div>
                <strong style="font-size: 16px;">Rp {{ number_format($totalOmset, 0, ',', '.') }}</strong>
            </div>
        </div>
        <a href="{{ route('admin.transactions.export') }}" class="btn btn-dark">Ekspor Rekap</a>
    </div>
</div>

<!-- Tabs & Alert -->
<div class="flex items-center justify-between gap-3 mb-4" style="flex-wrap: wrap;">
    <div class="seg-tabs">
        <a href="{{ route('admin.transactions.index', ['status' => 'semua', 'q' => $search, 'method' => $method]) }}" class="seg-tab {{ $status === 'semua' ? 'active' : '' }}">
            Semua <span class="pill-badge" style="padding: 1px 7px; font-size: 10.5px;">{{ $counts['semua'] }}</span>
        </a>
        <a href="{{ route('admin.transactions.index', ['status' => 'menunggu_pembayaran', 'q' => $search, 'method' => $method]) }}" class="seg-tab {{ $status === 'menunggu_pembayaran' ? 'active' : '' }}">
            Menunggu Pembayaran
            @if($counts['menunggu_pembayaran'] > 0)
                <span class="count-dot-red">{{ $counts['menunggu_pembayaran'] }}</span>
            @endif
        </a>
        <a href="{{ route('admin.transactions.index', ['status' => 'dikonfirmasi', 'q' => $search, 'method' => $method]) }}" class="seg-tab {{ $status === 'dikonfirmasi' ? 'active' : '' }}">
            Dikonfirmasi <span class="text-muted" style="font-size: 11px;">{{ $counts['dikonfirmasi'] }}</span>
        </a>
        <a href="{{ route('admin.transactions.index', ['status' => 'dibatalkan', 'q' => $search, 'method' => $method]) }}" class="seg-tab {{ $status === 'dibatalkan' ? 'active' : '' }}">
            Dibatalkan <span class="text-muted" style="font-size: 11px;">{{ $counts['dibatalkan'] }}</span>
        </a>
    </div>

    @if($counts['menunggu_pembayaran'] > 0)
        <div class="status-badge status-dibatalkan" style="padding: 7px 14px; text-transform: none; font-size: 12px;">
            ! {{ $counts['menunggu_pembayaran'] }} pesanan menunggu verifikasi admin
        </div>
    @endif
</div>

<!-- Search & Method Filter -->
<form method="GET" action="{{ route('admin.transactions.index') }}" class="flex items-center justify-between gap-3 mb-4" style="flex-wrap: wrap;">
    <input type="hidden" name="status" value="{{ $status }}">
    <input type="text" name="q" value="{{ $search }}" class="input-search" style="flex: 1; max-width: 420px;" placeholder="Cari kode booking, nama pemesan, atau unit...">
    <div class="flex items-center gap-2">
        <select name="method" class="select-clean" onchange="this.form.submit()">
            <option value="semua" {{ $method === 'semua' ? 'selected' : '' }}>Metode: Semua</option>
            <option value="qris" {{ $method === 'qris' ? 'selected' : '' }}>QRIS (Instan)</option>
            <option value="bca" {{ $method === 'bca' ? 'selected' : '' }}>Transfer BCA</option>
            <option value="mandiri" {{ $method === 'mandiri' ? 'selected' : '' }}>Transfer Mandiri</option>
        </select>
        <a href="{{ route('admin.transactions.index') }}" class="btn btn-white btn-sm" title="Reset">&#8635;</a>
    </div>
</form>

<!-- Table -->
<div class="table-wrap">
    <table class="data-table">
        <thead>
            <tr>
                <th>Kode Booking</th>
                <th>Pemesan</th>
                <th>Unit</th>
                <th>Jadwal</th>
                <th>Metode</th>
                <th>Status Pembayaran</th>
                <th style="text-align: right;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($bookings as $b)
                <tr>
                    <td>
                        <strong style="display: block; font-size: 14px;">{{ $b->booking_code }}</strong>
                        <span class="text-muted" style="font-size: 11px;">{{ $b->created_at?->format('d M, H:i') }} WIB</span>
                    </td>
                    <td>
                        <div class="flex items-center gap-2">
                            <span class="avatar-circle">{{ $b->customer_initials }}</span>
                            <div>
                                <strong style="display: block; font-size: 13px;">{{ $b->customer_name }}</strong>
                                <span class="text-muted" style="font-size: 11.5px;">{{ $b->customer_phone }}</span>
                            </div>
                        </div>
                    </td>
                    <td>
                        <strong style="display: block; font-size: 13px;">{{ $b->motorcycle?->name ?? '-' }}</strong>
                        <span class="text-muted" style="font-size: 11.5px;">{{ $b->motorcycle?->year }} &bull; {{ $b->motorcycle?->formatted_odometer }}</span>
                        <div class="{{ $b->status === 'menunggu_pembayaran' ? 'text-red' : '' }} fw-700" style="font-size: 12.5px; margin-top: 2px;">{{ $b->formatted_amount }}</div>
                    </td>
                    <td>
                        <strong style="display: block; font-size: 12.5px;">{{ $b->booking_date?->format('d M Y') }} &bull; {{ $b->booking_time }} WIB</strong>
                        <span class="text-muted" style="font-size: 11.5px;">{{ $b->delivery_location }}</span>
                    </td>
                    <td>
                        <span class="pill-badge" style="text-transform: none; letter-spacing: 0; font-size: 11.5px;">
                            {{ $b->payment_method_label }}
                        </span>
                    </td>
                    <td>
                        <span class="status-badge status-{{ $b->status }}" style="text-transform: none;">
                            &bull; {{ $b->status_label }}
                        </span>
                        @if($b->status === 'dikonfirmasi')
                            <div class="text-green fw-600" style="font-size: 11px; margin-top: 4px;">Lunas 100%</div>
                        @endif
                    </td>
                    <td style="text-align: right;">
                        @if($b->status === 'menunggu_pembayaran')
                            <div class="flex items-center gap-2" style="justify-content: flex-end;">
                                <button type="button" class="btn btn-green btn-sm"
                                        onclick="openConfirmModal('{{ $b->id }}', '{{ $b->booking_code }}', '{{ addslashes($b->customer_name) }}', '{{ addslashes($b->motorcycle?->name ?? '-') }}', '{{ $b->formatted_amount }}', '{{ $b->payment_method_label }}')">
                                    Konfirmasi
                                </button>
                                <form action="{{ route('admin.transactions.cancel', $b) }}" method="POST" onsubmit="return confirm('Batalkan pesanan {{ $b->booking_code }}?')">
                                    @csrf
                                    <button type="submit" class="btn btn-white btn-sm">&times; Batalkan</button>
                                </form>
                            </div>
                        @elseif($b->status === 'dikonfirmasi')
                            <a href="{{ route('booking.success', $b->booking_code) }}" target="_blank" class="btn btn-subtle btn-sm text-blue">Lihat Bukti Bayar</a>
                        @else
                            <span class="text-muted" style="font-size: 12px;">Dibatalkan</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 36px;" class="text-muted">Belum ada transaksi sesuai filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="flex items-center justify-between" style="padding: 12px 16px; border-top: 1px solid var(--surface-subtle); font-size: 12px; color: var(--text-muted);">
        <span>Menampilkan {{ $bookings->count() }} dari {{ $counts['semua'] }} pemesanan aktif</span>
        <span class="pill-badge" style="padding: 3px 9px; font-size: 11px;">1</span>
    </div>
</div>

<!-- Konfirmasi Pembayaran Modal (Figma node 46:4654) -->
<div id="confirmModal" class="modal-backdrop" onclick="if(event.target===this) closeConfirmModal()">
    <div class="modal-box" style="max-width: 460px;">
        <div class="flex items-center gap-3 mb-4">
            <span style="width: 44px; height: 44px; border-radius: 999px; background: var(--green-soft); color: var(--green-text); display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </span>
            <div>
                <h2 style="margin: 0; font-size: 20px; font-weight: 700;">Konfirmasi Pembayaran?</h2>
                <div class="text-muted" style="font-size: 12.5px;">Validasi mutasi kas masuk untuk pesanan ini.</div>
            </div>
        </div>

        <div style="background: var(--surface-subtle); border-radius: 10px; padding: 14px 16px; font-size: 13px; line-height: 1.6; margin-bottom: 14px;">
            Konfirmasi pembayaran untuk booking <strong id="cmCode"></strong> atas nama <strong id="cmName"></strong>?<br>
            Status booking akan berubah menjadi <strong class="text-green">Dikonfirmasi</strong> dan unit <strong id="cmUnit"></strong> otomatis ditandai <strong class="text-red">Terjual</strong> di katalog publik.
        </div>

        <div class="flex items-center justify-between" style="padding: 12px 16px; border: 1px solid var(--surface-border); border-radius: 10px; margin-bottom: 20px;">
            <span class="text-muted" style="font-size: 12.5px;">Nominal Pelunasan</span>
            <div style="text-align: right;">
                <strong id="cmAmount" style="font-size: 17px;"></strong>
                <div class="text-green fw-600" style="font-size: 11px;">(Lunas via <span id="cmMethod"></span>)</div>
            </div>
        </div>

        <form id="confirmForm" method="POST" action="">
            @csrf
            <div class="flex gap-3">
                <button type="button" class="btn btn-subtle" style="flex: 1;" onclick="closeConfirmModal()">Batal</button>
                <button type="submit" class="btn btn-green" style="flex: 1.5;">Ya, Konfirmasi Pembayaran</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openConfirmModal(id, code, name, unit, amount, method) {
        document.getElementById('cmCode').textContent = code;
        document.getElementById('cmName').textContent = name;
        document.getElementById('cmUnit').textContent = unit;
        document.getElementById('cmAmount').textContent = amount;
        document.getElementById('cmMethod').textContent = method;
        document.getElementById('confirmForm').action = "{{ url('/admin/transaksi') }}/" + id + "/konfirmasi";
        document.getElementById('confirmModal').classList.add('open');
    }
    function closeConfirmModal() {
        document.getElementById('confirmModal').classList.remove('open');
    }
</script>
@endpush
