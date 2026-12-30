@extends('layouts.app')

@section('title', 'Booking Berhasil — ' . $booking->booking_code)

@section('content')
<div class="container" style="padding-top: 28px; max-width: 820px;">
    <div class="breadcrumb">
        <a href="{{ route('home') }}#katalog">Katalog</a>
        <span>&rsaquo;</span>
        <a href="{{ route('motor.show', $booking->motorcycle->slug) }}">{{ $booking->motorcycle->name }}</a>
        <span>&rsaquo;</span>
        <strong>Selesai</strong>
    </div>

    <!-- Stepper -->
    <div class="stepper">
        <div class="stepper-item done">
            <span class="stepper-circle">&#10003;</span>
            <div><div class="stepper-title" style="text-decoration: line-through; color: var(--text-muted);">1. Data Diri</div></div>
        </div>
        <div class="stepper-item done">
            <span class="stepper-circle">&#10003;</span>
            <div><div class="stepper-title" style="text-decoration: line-through; color: var(--text-muted);">2. Pembayaran</div></div>
        </div>
        <div class="stepper-item active">
            <span class="stepper-circle">3</span>
            <div><div class="stepper-title">3. Selesai</div></div>
        </div>
    </div>

    <!-- Success Card -->
    <div class="card card-pad" style="border-top: 3px solid var(--red); padding: 40px 36px;">
        <div style="text-align: center; margin-bottom: 28px;">
            <span style="width: 56px; height: 56px; border-radius: 999px; background: var(--text-dark); color: #fff; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 16px; box-shadow: 0 0 0 8px var(--surface-subtle);">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M20 6 9 17l-5-5"/></svg>
            </span>
            <div>
                <span class="pill-badge mb-2">
                    <span class="dot dot-red"></span>
                    TRANSAKSI TERVERIFIKASI
                </span>
            </div>
            <h1 style="font-size: 32px; font-weight: 700; letter-spacing: -0.02em; margin: 10px 0 8px;">Booking Berhasil Dibuat</h1>
            <p class="text-muted" style="margin: 0 auto; max-width: 420px; font-size: 14px;">
                Pesanan unit motor Anda telah tercatat dalam sistem resmi Reymoto.
            </p>
        </div>

        <div class="flex items-center justify-between gap-4 mb-4" style="padding: 18px 22px; background: var(--surface-subtle); border-radius: 12px; flex-wrap: wrap;">
            <div>
                <div class="text-muted" style="font-size: 10.5px; font-weight: 700; letter-spacing: 0.06em; text-transform: uppercase;">Kode Booking Resmi</div>
                <div class="flex items-center gap-3 mt-1">
                    <strong style="font-size: 28px; letter-spacing: 0.04em;">{{ $booking->booking_code }}</strong>
                    <button type="button" class="btn btn-white btn-sm" onclick="copyText('{{ $booking->booking_code }}', this)">Salin</button>
                </div>
            </div>
            <span class="pill-badge" style="text-transform: none; letter-spacing: 0; background: var(--surface-muted); font-size: 12px;">
                <span class="dot {{ $booking->status === 'dikonfirmasi' ? 'dot-green' : 'dot-amber' }}"></span>
                {{ $booking->status === 'dikonfirmasi' ? 'Pembayaran telah dikonfirmasi admin' : 'Menunggu konfirmasi pembayaran oleh admin' }}
            </span>
        </div>

        <div style="padding: 20px 22px; background: var(--surface-subtle); border-radius: 12px; margin-bottom: 18px;">
            <div class="flex items-center justify-between mb-3" style="font-size: 11px; color: var(--text-muted); font-weight: 700; letter-spacing: 0.05em;">
                <span>RINGKASAN PEMESANAN</span>
                <span>{{ $booking->invoice_number }}</span>
            </div>
            <div class="flex-col gap-3" style="font-size: 13.5px;">
                <div class="flex justify-between"><span class="text-muted">Unit Motor</span><strong>{{ $booking->motorcycle->name }}</strong></div>
                <div class="flex justify-between">
                    <span class="text-muted">Total Pembayaran</span>
                    <strong>{{ $booking->formatted_amount }} <span class="text-red" style="font-size: 12px;">({{ $booking->payment_method_label }})</span></strong>
                </div>
                <div class="flex justify-between"><span class="text-muted">Tanggal &amp; Waktu</span><strong>{{ $booking->booking_date->translatedFormat('d F Y') }} &bull; {{ $booking->booking_time }} WIB</strong></div>
                <div class="flex justify-between"><span class="text-muted">Nama Pemesan</span><strong>{{ $booking->customer_name }}</strong></div>
                <div class="flex justify-between"><span class="text-muted">WhatsApp</span><strong>{{ $booking->customer_phone }}</strong></div>
            </div>
        </div>

        <div class="alert alert-info mb-6">
            Silakan konfirmasi ke admin kami via WhatsApp untuk verifikasi serah terima unit dan kelengkapan dokumen asli.
        </div>

        @php
            $waMessage = urlencode("Halo Admin Reymoto, saya sudah melakukan booking unit {$booking->motorcycle->name} dengan Kode Booking: {$booking->booking_code} atas nama {$booking->customer_name} ({$booking->formatted_amount}). Mohon konfirmasinya.");
        @endphp
        <div class="flex gap-3" style="flex-wrap: wrap;">
            <a href="https://wa.me/6281234567890?text={{ $waMessage }}" target="_blank" rel="noopener" class="btn btn-wa btn-lg" style="flex: 1;">
                Hubungi Admin via WhatsApp
            </a>
            <a href="{{ route('home') }}#katalog" class="btn btn-white btn-lg">Kembali ke Katalog</a>
        </div>
    </div>
</div>
@endsection
