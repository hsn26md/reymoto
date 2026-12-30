@extends('layouts.app')

@section('title', 'Pesan Terkirim — Reymoto')

@section('content')
<div class="container" style="padding-top: 28px; max-width: 780px;">
    <div class="breadcrumb">
        <a href="{{ route('home') }}">Beranda</a>
        <span>/</span>
        <a href="{{ route('home') }}#katalog">Katalog Motor</a>
        <span>/</span>
        <strong>Permintaan Terkirim</strong>
    </div>

    <div class="card card-pad" style="border-top: 3px solid var(--red); padding: 40px 36px; text-align: center;">
        <span style="width: 58px; height: 58px; border-radius: 999px; background: var(--green-soft); color: var(--green-text); display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px;">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        </span>
        <div>
            <span class="pill-badge mb-2">
                <span class="dot dot-green"></span>
                TIKET PERMINTAAN #{{ $ticket->ticket_code }}
            </span>
        </div>
        <h1 style="font-size: 30px; font-weight: 700; letter-spacing: -0.02em; margin: 10px 0 8px;">Pesan &amp; Permintaan Kontak Terkirim</h1>
        <p class="text-muted" style="max-width: 480px; margin: 0 auto 24px; font-size: 13.5px;">
            Admin showroom Reymoto siap membantu Anda untuk informasi detail unit, negosiasi santai, cek fisik di garasi, atau pertanyaan legalitas surat.
        </p>

        <div style="text-align: left; background: var(--surface-subtle); border-radius: 12px; padding: 18px 22px; margin-bottom: 20px;">
            <div class="flex justify-between items-center mb-3">
                <span class="text-muted" style="font-size: 10.5px; font-weight: 700; letter-spacing: 0.06em;">KONTAK RESMI GARASI</span>
                <span class="status-badge status-tersedia" style="text-transform: none; font-size: 11px;">&bull; Online &amp; Siap Respon</span>
            </div>
            <div class="flex items-center justify-between gap-4" style="flex-wrap: wrap;">
                <div class="flex items-center gap-3">
                    <span style="width: 40px; height: 40px; border-radius: 999px; background: var(--green-text); color: #fff; display: inline-flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                    </span>
                    <div>
                        <div class="text-muted" style="font-size: 12.5px;">Admin Layanan Pelanggan Reymoto</div>
                        <div class="flex items-center gap-2">
                            <strong style="font-size: 19px;">+62 812-3456-7890</strong>
                            <button type="button" class="btn btn-white btn-sm" style="padding: 3px 9px; font-size: 11px;" onclick="copyText('+6281234567890', this)">Salin</button>
                        </div>
                    </div>
                </div>
                <div style="text-align: right; font-size: 12px;">
                    <div class="text-muted">Estimasi Kecepatan Balas</div>
                    <strong>Dalam 3 - 5 menit</strong>
                    <div class="text-muted mt-1">Jam Operasional Garasi</div>
                    <strong>09:00 - 18:00 WIB</strong>
                </div>
            </div>
        </div>

        @php
            $unitText = $ticket->motorcycle ? " terkait unit {$ticket->motorcycle->name} ({$ticket->motorcycle->sku})" : "";
            $waLink = 'https://wa.me/6281234567890?text=' . urlencode("Halo Admin Reymoto, saya menghubungi dari tiket #{$ticket->ticket_code}{$unitText}.");
        @endphp
        <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn btn-green btn-lg w-full mb-3">
            Lanjut Chat di WhatsApp (+62 812-3456-7890)
        </a>
        <div class="flex gap-3" style="flex-wrap: wrap;">
            <a href="{{ route('home') }}" class="btn btn-subtle" style="flex: 1;">Kembali ke Beranda</a>
            <a href="{{ route('home') }}#katalog" class="btn btn-subtle" style="flex: 1;">Lihat Katalog Lainnya</a>
        </div>
    </div>

    <!-- Panduan Langkah Selanjutnya -->
    <div class="card card-pad mt-6">
        <div class="flex items-center gap-2 mb-4">
            <span style="width: 3px; height: 18px; background: var(--red); border-radius: 2px;"></span>
            <strong style="font-size: 16px;">Panduan Langkah Selanjutnya</strong>
        </div>
        <div class="steps-grid" style="grid-template-columns: repeat(3, 1fr);">
            <div style="background: var(--surface-subtle); padding: 18px; border-radius: 10px;">
                <span class="step-num" style="background: #fff; color: var(--text); width: 26px; height: 26px; font-size: 12px; margin-bottom: 10px;">1</span>
                <strong style="display: block; margin-bottom: 4px; font-size: 13.5px;">Terhubung Langsung</strong>
                <span class="text-muted" style="font-size: 12px;">Terhubung langsung dengan Admin showroom Reymoto untuk konsultasi unit motor pilihan Anda.</span>
            </div>
            <div style="background: var(--surface-subtle); padding: 18px; border-radius: 10px;">
                <span class="step-num" style="background: #fff; color: var(--text); width: 26px; height: 26px; font-size: 12px; margin-bottom: 10px;">2</span>
                <strong style="display: block; margin-bottom: 4px; font-size: 13.5px;">Verifikasi Unit &amp; Surat</strong>
                <span class="text-muted" style="font-size: 12px;">Admin mengonfirmasi ketersediaan unit serta validitas keaslian dokumen STNK &amp; BPKB.</span>
            </div>
            <div style="background: var(--surface-subtle); padding: 18px; border-radius: 10px;">
                <span class="step-num" style="background: #fff; color: var(--text); width: 26px; height: 26px; font-size: 12px; margin-bottom: 10px;">3</span>
                <strong style="display: block; margin-bottom: 4px; font-size: 13.5px;">Jadwalkan Kunjungan</strong>
                <span class="text-muted" style="font-size: 12px;">Sepakati tanggal dan jam untuk cek fisik mesin langsung di garasi showroom Reymoto.</span>
            </div>
        </div>
    </div>
    <p class="text-muted" style="text-align: center; font-size: 12px; margin-top: 16px;">Transaksi resmi Reymoto dilakukan transparan di showroom tanpa perantara tidak dikenal.</p>
</div>
@endsection
