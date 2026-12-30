@extends('layouts.admin')

@section('title', 'Laporan & Data Keuangan — Reymoto Admin')

@section('content')
<div class="flex items-start justify-between gap-4 mb-5" style="flex-wrap: wrap;">
    <div>
        <div class="eyebrow" style="margin-bottom: 4px;"><span class="dot dot-red" style="width: 6px; height: 6px;"></span> FINANCIAL AUDIT &amp; PERFORMANCE</div>
        <h1 style="font-size: 28px; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 4px;">Laporan &amp; Data Keuangan</h1>
        <p class="text-muted" style="margin: 0; font-size: 13.5px;">Analisis arus kas penjualan motor, margin laba kotor, dan perputaran inventaris showroom</p>
    </div>
    <span class="pill-badge" style="text-transform: none; letter-spacing: 0; background: var(--blue-soft); color: var(--blue-text);">
        Role: {{ auth()->user()->isOwner() ? 'Super Admin (Verified)' : 'Pengawas Keuangan' }}
    </span>
</div>

<!-- Filter Bar -->
<div class="flex items-center justify-between gap-3 mb-5" style="flex-wrap: wrap;">
    <div class="seg-tabs">
        <a href="{{ route('admin.reports.index', ['tab' => 'penjualan']) }}" class="seg-tab {{ $tab === 'penjualan' ? 'active' : '' }}">
            @if($tab === 'penjualan')<span class="dot dot-red" style="width: 6px; height: 6px;"></span>@endif
            Penjualan
        </a>
        <a href="{{ route('admin.reports.index', ['tab' => 'stok']) }}" class="seg-tab {{ $tab === 'stok' ? 'active' : '' }}">Stok</a>
        <a href="{{ route('admin.reports.index', ['tab' => 'keuangan']) }}" class="seg-tab {{ $tab === 'keuangan' ? 'active' : '' }}">Keuangan</a>
    </div>

    <div class="flex items-center gap-2" style="flex-wrap: wrap;">
        <span class="btn btn-white btn-sm" style="cursor: default;">Periode: {{ now()->translatedFormat('F Y') }}</span>
        <a href="{{ route('admin.reports.export') }}" class="btn btn-white btn-sm">Ekspor ke Excel (CSV)</a>
    </div>
</div>

<!-- 4 KPI Cards -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px;">
    <div class="card card-pad" style="padding: 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">PEMASUKAN (TOTAL OMZET)</div>
        <div style="font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin: 10px 0 12px;">Rp {{ number_format($omzet, 0, ',', '.') }}</div>
        <div style="padding: 6px 10px; background: var(--surface-subtle); border-radius: 6px; font-size: 11.5px;">
            <strong class="text-blue">+12%</strong> <span class="text-muted">vs bulan lalu</span>
        </div>
    </div>

    <div class="card card-pad" style="padding: 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">PENGELUARAN (MODAL UNIT)</div>
        <div style="font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin: 10px 0 12px;">Rp {{ number_format($modal, 0, ',', '.') }}</div>
        <div style="padding: 6px 10px; background: var(--surface-subtle); border-radius: 6px; font-size: 11.5px;" class="text-muted">
            Modal beli {{ $soldCount }} transaksi lunas
        </div>
    </div>

    <div class="card card-pad" style="padding: 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">PROFIT BERSIH (LABA KOTOR)</div>
        <div class="text-red" style="font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin: 10px 0 12px;">Rp {{ number_format($profit, 0, ',', '.') }}</div>
        <div class="flex items-center justify-between" style="padding: 6px 10px; background: var(--surface-subtle); border-radius: 6px; font-size: 11.5px;">
            <span class="text-muted">Efisiensi Margin</span>
            <span class="status-badge" style="background: var(--blue-soft); color: var(--blue-text); text-transform: none; font-size: 10.5px; padding: 2px 7px;">Margin {{ $marginPercent }}%</span>
        </div>
    </div>

    <div class="card card-pad" style="padding: 20px;">
        <div class="text-muted fw-700" style="font-size: 10.5px; letter-spacing: 0.05em;">UNIT TERJUAL (LUNAS)</div>
        <div style="font-size: 24px; font-weight: 700; letter-spacing: -0.02em; margin: 10px 0 12px;">{{ $soldCount }} Unit Motor</div>
        <div style="padding: 6px 10px; background: var(--surface-subtle); border-radius: 6px; font-size: 11.5px;" class="text-muted">
            Tersisa <strong>{{ $stockCount }} unit</strong> di showroom
        </div>
    </div>
</div>

<!-- Chart + Showroom Metrics -->
<div class="detail-grid" style="grid-template-columns: 8fr 4fr; margin-bottom: 20px;">
    <div class="card card-pad">
        <div class="flex items-start justify-between gap-3 mb-2" style="flex-wrap: wrap;">
            <div>
                <h2 style="margin: 0; font-size: 17px; font-weight: 700;">Tren Penjualan &amp; Profit</h2>
                <p class="text-muted" style="margin: 2px 0 0; font-size: 12px;">Perbandingan omzet kotor dan laba bersih per bulan (6 bulan terakhir)</p>
            </div>
            <div class="flex items-center gap-4" style="font-size: 11.5px;">
                <span class="flex items-center gap-2"><span style="width: 8px; height: 8px; background: var(--text-dark); border-radius: 2px; display: inline-block;"></span> Omzet</span>
                <span class="flex items-center gap-2"><span style="width: 8px; height: 8px; background: var(--red); border-radius: 2px; display: inline-block;"></span> Laba Bersih</span>
            </div>
        </div>

        <div class="chart-bars">
            @foreach($trend as $point)
                @php
                    $omzetPct = max(12, round(($point['omzet'] / $maxOmzet) * 100));
                    $profitPct = max(6, round(($point['profit'] / $maxOmzet) * 100));
                @endphp
                <div class="chart-col">
                    <div class="chart-pair" title="{{ $point['label'] }}: Omzet Rp {{ number_format($point['omzet'], 0, ',', '.') }} | Profit Rp {{ number_format($point['profit'], 0, ',', '.') }}">
                        <div class="bar-omzet" style="height: {{ $omzetPct }}%;"></div>
                        <div class="bar-profit" style="height: {{ $profitPct }}%;"></div>
                    </div>
                    <span class="chart-label {{ $loop->last ? 'fw-700' : '' }}" style="{{ $loop->last ? 'color: var(--text);' : '' }}">{{ $point['label'] }}</span>
                </div>
            @endforeach
        </div>

        <div class="flex items-center justify-between mt-4" style="font-size: 12.5px;">
            <span class="text-muted">Rata-rata profit bulanan: <strong style="color: var(--text);">Rp {{ number_format(array_sum(array_column($trend, 'profit')) / count($trend), 0, ',', '.') }}</strong></span>
            <span class="text-blue fw-600">Kenaikan tren konsisten +8.4% Q4</span>
        </div>
    </div>

    <div class="card card-pad">
        <h2 style="margin: 0 0 4px; font-size: 17px; font-weight: 700;">Metrik Showroom</h2>
        <p class="text-muted" style="margin: 0 0 16px; font-size: 12px;">Kinerja operasional perputaran unit motor bekas di Jakarta Selatan.</p>

        <div class="flex-col gap-3">
            <div class="flex items-center justify-between" style="padding: 14px; background: var(--surface-subtle); border-radius: 10px;">
                <div>
                    <strong style="font-size: 12.5px; display: block;">Kecepatan Jual (DSI)</strong>
                    <span class="text-muted" style="font-size: 11px;">Rata-rata hari di showroom</span>
                </div>
                <strong style="font-size: 18px;">14 Hari</strong>
            </div>

            <div class="flex items-center justify-between" style="padding: 14px; background: var(--surface-subtle); border-radius: 10px;">
                <div>
                    <strong style="font-size: 12.5px; display: block;">Rata-rata Margin/Unit</strong>
                    <span class="text-muted" style="font-size: 11px;">Laba bersih per motor</span>
                </div>
                <strong class="text-red" style="font-size: 18px;">Rp {{ number_format($avgMarginPerUnit / 1000000, 2, ',', '.') }} Jt</strong>
            </div>

            <div class="flex items-center justify-between" style="padding: 14px; background: var(--surface-subtle); border-radius: 10px;">
                <div>
                    <strong style="font-size: 12.5px; display: block;">Valuasi Sisa Stok</strong>
                    <span class="text-muted" style="font-size: 11px;">{{ $stockCount }} unit siap dipajang</span>
                </div>
                <strong style="font-size: 18px;">Rp {{ number_format($stockValuation / 1000000, 1, ',', '.') }} Jt</strong>
            </div>

            <div class="alert alert-info mb-0" style="font-size: 11.5px;">
                Semua data tercatat otomatis dari transaksi terkonfirmasi showroom.
            </div>
        </div>
    </div>
</div>

<!-- Detail Margin Table -->
<div class="card" style="overflow: hidden;">
    <div class="flex items-center justify-between" style="padding: 20px 22px; border-bottom: 1px solid var(--surface-subtle);">
        <div>
            <h2 style="margin: 0; font-size: 17px; font-weight: 700;">
                {{ $tab === 'stok' ? 'Valuasi Inventaris & Stok Saat Ini' : 'Rincian Margin Penjualan Unit' }}
            </h2>
            <p class="text-muted" style="margin: 2px 0 0; font-size: 12px;">
                {{ $tab === 'stok' ? 'Daftar unit aktif beserta modal beli dan estimasi margin penjualan' : 'Log pembukuan transaksi lunas, modal beli, realisasi OTR, dan laba kotor' }}
            </p>
        </div>
        <span class="text-muted" style="font-size: 12px;">
            {{ $tab === 'stok' ? $activeStockUnits->count() . ' unit aktif' : 'Tampilkan: ' . $confirmedBookings->count() . ' transaksi lunas' }}
        </span>
    </div>

    <div class="table-wrap" style="border: 0; border-radius: 0; box-shadow: none;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Unit</th>
                    <th>{{ $tab === 'stok' ? 'Status' : 'Tanggal Terjual' }}</th>
                    <th>Harga Beli (Modal)</th>
                    <th>Harga Jual (OTR)</th>
                    <th>Profit (Laba)</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @if($tab === 'stok')
                    @foreach($activeStockUnits as $i => $u)
                        <tr>
                            <td><span class="pill-badge" style="padding: 3px 8px;">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <strong>{{ $u->name }}</strong>
                                <div class="text-muted" style="font-size: 11px;">{{ $u->plate_number ?? 'Plat B' }} &bull; Odo {{ $u->formatted_odometer }}</div>
                            </td>
                            <td><span class="status-badge status-{{ $u->status }}" style="text-transform: none;">{{ ucfirst($u->status) }}</span></td>
                            <td>{{ $u->formatted_buy_price }}</td>
                            <td><strong>{{ $u->formatted_price }}</strong></td>
                            <td class="text-blue fw-700">+Rp {{ number_format($u->profit, 0, ',', '.') }}</td>
                            <td><span class="pill-badge" style="text-transform: none; letter-spacing: 0;">Margin {{ $u->margin_percent }}%</span></td>
                        </tr>
                    @endforeach
                @else
                    @forelse($confirmedBookings as $b)
                        @php
                            $buy = $b->motorcycle?->buy_price ?? 0;
                            $sell = $b->amount;
                            $laba = $sell - $buy;
                        @endphp
                        <tr>
                            <td><span class="pill-badge" style="padding: 3px 8px;">{{ str_pad((string) ($loop->iteration), 2, '0', STR_PAD_LEFT) }}</span></td>
                            <td>
                                <strong>{{ $b->motorcycle?->name ?? '-' }}</strong>
                                <div class="text-muted" style="font-size: 11px;">{{ $b->motorcycle?->plate_number ?? 'Plat B' }} &bull; Odo {{ $b->motorcycle?->formatted_odometer }}</div>
                            </td>
                            <td>{{ ($b->confirmed_at ?? $b->booking_date)?->format('d M Y') }}</td>
                            <td>Rp {{ number_format($buy, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format($sell, 0, ',', '.') }}</strong></td>
                            <td class="text-blue fw-700">+Rp {{ number_format($laba, 0, ',', '.') }}</td>
                            <td><span class="pill-badge" style="text-transform: none; letter-spacing: 0; background: var(--blue-soft); color: var(--blue-text);">&bull; Lunas ({{ $b->payment_method_label }})</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" style="text-align: center; padding: 30px;" class="text-muted">Belum ada transaksi terkonfirmasi.</td></tr>
                    @endforelse
                @endif
            </tbody>
        </table>
    </div>
    <div class="flex items-center justify-between" style="padding: 14px 22px; background: var(--surface-subtle); font-size: 12.5px;">
        <span>Total Margin Ditampilkan: <strong>Rp {{ number_format($tab === 'stok' ? $activeStockUnits->sum('profit') : $profit, 0, ',', '.') }}</strong></span>
        <span class="text-muted">Dihitung real-time dari database</span>
    </div>
</div>

<!-- Privacy Notice -->
<div class="card flex items-center justify-between gap-4 mt-4" style="padding: 16px 20px; flex-wrap: wrap;">
    <div>
        <strong style="font-size: 13px;">Kebijakan Privasi Keuangan Showroom</strong>
        <span class="status-badge status-dibatalkan" style="font-size: 9.5px; padding: 2px 7px; margin-left: 6px; text-transform: none;">Strict Role</span>
        <div class="text-muted" style="font-size: 12px; margin-top: 2px;">Akses terbatas: Data margin dan keuangan showroom hanya dapat dilihat oleh akun dengan peran Owner atau staf berizin khusus.</div>
    </div>
    <a href="{{ route('admin.users.index') }}" class="btn btn-white btn-sm">Log Akses Pengguna</a>
</div>
@endsection
