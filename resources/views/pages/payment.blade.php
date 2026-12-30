@extends('layouts.app')

@section('title', 'Pilih Metode Pembayaran — ' . $booking->booking_code)

@section('content')
<div class="container" style="padding-top: 28px;">
    <div class="flex items-center justify-between gap-3 mb-4" style="flex-wrap: wrap;">
        <div class="breadcrumb" style="margin-bottom: 0;">
            <a href="{{ route('home') }}#katalog">Katalog</a>
            <span>&rsaquo;</span>
            <a href="{{ route('motor.show', $booking->motorcycle->slug) }}">{{ $booking->motorcycle->name }}</a>
            <span>&rsaquo;</span>
            <strong>Pembayaran</strong>
        </div>
        <span class="pill-badge" style="text-transform: none; letter-spacing: 0;">
            <span class="dot dot-red"></span>
            ID Pesanan: <strong>{{ $booking->booking_code }}</strong>
        </span>
    </div>

    <!-- Stepper -->
    <div class="stepper">
        <div class="stepper-item done">
            <span class="stepper-circle">&#10003;</span>
            <div>
                <div class="stepper-sub">LANGKAH 01</div>
                <div class="stepper-title">1. Data Diri</div>
            </div>
        </div>
        <div class="stepper-item active">
            <span class="stepper-circle">02</span>
            <div>
                <div class="stepper-sub">TAHAP AKTIF &bull;</div>
                <div class="stepper-title">2. Informasi Pembayaran</div>
            </div>
        </div>
        <div class="stepper-item">
            <span class="stepper-circle">03</span>
            <div>
                <div class="stepper-sub">LANGKAH 03</div>
                <div class="stepper-title">3. Selesai</div>
            </div>
        </div>
    </div>

    <form action="{{ route('booking.payment.confirm', $booking->booking_code) }}" method="POST" id="paymentForm">
        @csrf
        <input type="hidden" name="payment_method" id="paymentMethodInput" value="{{ old('payment_method', 'qris') }}">

        <div class="detail-grid" style="grid-template-columns: 7fr 5fr;">
            <div>
                <div class="eyebrow mb-2">PROSES PELUNASAN LANGSUNG</div>
                <h1 style="font-size: 28px; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 6px;">Pilih Metode Pembayaran</h1>
                <p class="text-muted" style="margin: 0 0 20px; font-size: 13.5px;">Pilih metode pembayaran aman tanpa biaya tambahan untuk menyelesaikan pemesanan unit secara resmi dan instan.</p>

                <div class="pay-tabs">
                    <button type="button" class="pay-tab active" id="tabQris" onclick="switchPaymentTab('qris')">
                        QRIS (Instan &amp; Semua E-Wallet/Bank) <span class="dot dot-red" style="width: 5px; height: 5px;"></span>
                    </button>
                    <button type="button" class="pay-tab" id="tabBank" onclick="switchPaymentTab('bca')">
                        Transfer Bank Manual
                    </button>
                </div>

                <!-- QRIS Panel -->
                <div id="panelQris" class="qris-box">
                    <div class="flex items-center justify-between mb-4" style="padding: 10px 14px; background: var(--surface-subtle); border-radius: 8px; font-size: 12.5px;">
                        <div class="flex items-center gap-2">
                            <span style="background: var(--text); color: #fff; font-weight: 800; font-size: 10px; padding: 3px 7px; border-radius: 4px;">QRIS</span>
                            <strong>Standar Pembayaran Nasional</strong>
                        </div>
                        <span class="text-muted">Batas Waktu: <strong id="countdownTimer" style="color: var(--text);">23:59:48</strong></span>
                    </div>

                    <div class="qris-qr-frame">
                        <svg width="160" height="160" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="21" height="21" fill="#ffffff"/>
                            <path fill="#1a1c1d" d="M1 1h6v6H1V1zm1 1v4h4V2H2zm1 1h2v2H3V3z"/>
                            <path fill="#1a1c1d" d="M14 1h6v6h-6V1zm1 1v4h4V2h-4zm1 1h2v2h-2V3z"/>
                            <path fill="#1a1c1d" d="M1 14h6v6H1v-6zm1 1v4h4v-4H2zm1 1h2v2H3v-2z"/>
                            <rect x="9" y="1" width="2" height="2" fill="#1a1c1d"/>
                            <rect x="11" y="3" width="2" height="2" fill="#1a1c1d"/>
                            <rect x="8" y="5" width="3" height="1" fill="#1a1c1d"/>
                            <rect x="1" y="9" width="3" height="2" fill="#1a1c1d"/>
                            <rect x="5" y="10" width="2" height="2" fill="#1a1c1d"/>
                            <rect x="9" y="9" width="3" height="3" fill="#e10600"/>
                            <rect x="10" y="10" width="1" height="1" fill="#fff"/>
                            <rect x="13" y="8" width="2" height="2" fill="#1a1c1d"/>
                            <rect x="16" y="9" width="4" height="1" fill="#1a1c1d"/>
                            <rect x="14" y="12" width="2" height="3" fill="#1a1c1d"/>
                            <rect x="18" y="12" width="2" height="2" fill="#1a1c1d"/>
                            <rect x="8" y="14" width="2" height="2" fill="#1a1c1d"/>
                            <rect x="11" y="15" width="2" height="2" fill="#1a1c1d"/>
                            <rect x="14" y="17" width="3" height="2" fill="#1a1c1d"/>
                            <rect x="18" y="16" width="2" height="4" fill="#1a1c1d"/>
                            <rect x="9" y="18" width="2" height="2" fill="#1a1c1d"/>
                        </svg>
                        <div class="text-muted mt-2" style="font-size: 11px;">NMID: ID1020084729188</div>
                    </div>

                    <div class="text-muted" style="font-size: 11px; letter-spacing: 0.06em; text-transform: uppercase; font-weight: 600;">Total Pembayaran Pas</div>
                    <div style="font-size: 28px; font-weight: 700; letter-spacing: -0.02em; margin: 4px 0 8px;">{{ $booking->formatted_amount }}</div>
                    <span class="pill-badge" style="text-transform: none; letter-spacing: 0;">Merchant Resmi: PT Reymoto Motor Indonesia</span>

                    <div style="text-align: left; margin-top: 24px; padding: 16px 18px; background: var(--surface-subtle); border-radius: 10px; font-size: 12.5px; color: var(--text-muted); line-height: 1.7;">
                        <strong style="color: var(--text); display: block; margin-bottom: 4px;">Panduan Pembayaran QRIS:</strong>
                        1. Buka aplikasi m-Banking (BCA, Mandiri, BRI, BNI, dll.) atau E-Wallet (GoPay, OVO, ShopeePay, DANA).<br>
                        2. Pilih menu <strong>Scan QR / QRIS</strong> di halaman utama aplikasi Anda.<br>
                        3. Arahkan kamera ke kode QRIS di atas hingga terdeteksi secara otomatis.<br>
                        4. Periksa detail penerima memastikan tertulis <strong>Reymoto Motor</strong> dengan nominal <strong>{{ $booking->formatted_amount }}</strong>.<br>
                        5. Masukkan PIN transaksi Anda untuk menyelesaikan pembayaran.
                    </div>
                </div>

                <!-- Transfer Bank Panel -->
                <div id="panelBank" class="qris-box" style="display: none; text-align: left;">
                    <h3 style="margin: 0 0 6px; font-size: 16px;">Pilih Rekening Tujuan Resmi</h3>
                    <p class="text-muted" style="margin: 0 0 18px; font-size: 12.5px;">Transfer tepat sesuai nominal agar proses verifikasi admin lebih cepat.</p>

                    <label class="card flex items-center justify-between gap-3 mb-3" style="padding: 16px; cursor: pointer; border-color: var(--text);">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="bank_choice" value="bca" checked onchange="document.getElementById('paymentMethodInput').value='bca'">
                            <div>
                                <strong>Bank BCA &mdash; PT Reymoto Motor Indonesia</strong>
                                <div style="font-size: 18px; font-weight: 700; letter-spacing: 0.04em; margin-top: 2px;">5420 8891 2034</div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-subtle btn-sm" onclick="copyText('542088912034', this)">Salin</button>
                    </label>

                    <label class="card flex items-center justify-between gap-3 mb-4" style="padding: 16px; cursor: pointer;">
                        <div class="flex items-center gap-3">
                            <input type="radio" name="bank_choice" value="mandiri" onchange="document.getElementById('paymentMethodInput').value='mandiri'">
                            <div>
                                <strong>Bank Mandiri &mdash; PT Reymoto Motor Indonesia</strong>
                                <div style="font-size: 18px; font-weight: 700; letter-spacing: 0.04em; margin-top: 2px;">1240 0098 7654 3</div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-subtle btn-sm" onclick="copyText('1240009876543', this)">Salin</button>
                    </label>

                    <div class="alert alert-info mb-0" style="font-size: 12.5px;">
                        Setelah transfer berhasil, klik tombol <strong>Saya Sudah Bayar</strong> di sebelah kanan untuk mendapatkan kode booking resmi dan konfirmasi ke admin via WhatsApp.
                    </div>
                </div>
            </div>

            <!-- Right Order Summary -->
            <aside class="flex-col gap-3">
                <div class="card card-pad">
                    <div class="flex items-center justify-between mb-4">
                        <strong style="font-size: 16px;">Ringkasan Pemesanan</strong>
                        <span class="status-badge status-dibatalkan" style="text-transform: none; font-size: 11px;">&bull; Menunggu Pembayaran</span>
                    </div>

                    <div class="flex items-center gap-3 mb-4">
                        <img src="{{ $booking->motorcycle->image_url }}" alt="{{ $booking->motorcycle->name }}" style="width: 72px; height: 52px; border-radius: 8px; object-fit: cover;">
                        <div>
                            <div class="eyebrow" style="font-size: 9.5px;">UNIT PILIHAN</div>
                            <strong style="font-size: 14px;">{{ $booking->motorcycle->name }}</strong>
                            <div class="text-muted" style="font-size: 12px;">{{ $booking->motorcycle->transmission }} &bull; {{ $booking->motorcycle->engine_cc_short }}</div>
                        </div>
                    </div>

                    <div style="background: var(--surface-subtle); border-radius: 10px; padding: 14px; font-size: 12.5px;" class="flex-col gap-2 mb-4">
                        <div class="flex justify-between"><span class="text-muted">Waktu Pemesanan</span><strong>{{ $booking->booking_date->translatedFormat('d F Y') }} &bull; {{ $booking->booking_time }} WIB</strong></div>
                        <div class="flex justify-between"><span class="text-muted">Nama Pemesan</span><strong>{{ $booking->customer_name }}</strong></div>
                        <div class="flex justify-between"><span class="text-muted">Kontak WhatsApp</span><strong>{{ $booking->customer_phone }}</strong></div>
                        <div class="flex justify-between"><span class="text-muted">Lokasi Unit</span><strong>Jakarta Selatan</strong></div>
                    </div>

                    <div class="flex items-center justify-between mb-3">
                        <strong style="font-size: 15px;">Total Harga Unit</strong>
                        <strong style="font-size: 20px; letter-spacing: -0.02em;">{{ $booking->formatted_amount }}</strong>
                    </div>

                    <div class="alert alert-info mb-3" style="font-size: 12px;">
                        Total pembayaran tepat sesuai harga unit tanpa potongan atau biaya booking tambahan.
                    </div>

                    <div class="flex-col gap-2 text-muted" style="font-size: 11.5px;">
                        <span>Enkripsi Transaksi Langsung Terproteksi</span>
                        <span>Kuitansi Digital Resmi Diterbitkan Otomatis</span>
                    </div>
                </div>

                <a href="javascript:void(0)" onclick="openContactModal()" class="card flex items-center justify-between gap-3" style="padding: 14px 18px;">
                    <div>
                        <strong style="font-size: 13px;">Ada kendala saat transfer?</strong>
                        <div class="text-muted" style="font-size: 11.5px;">Tim siap siaga memverifikasi bukti bayar</div>
                    </div>
                    <span class="text-muted">&rsaquo;</span>
                </a>

                <button type="submit" class="btn btn-dark btn-lg w-full">
                    Saya Sudah Bayar &rarr;
                </button>
            </aside>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function switchPaymentTab(method) {
        const isQris = method === 'qris';
        document.getElementById('panelQris').style.display = isQris ? 'block' : 'none';
        document.getElementById('panelBank').style.display = isQris ? 'none' : 'block';
        document.getElementById('tabQris').classList.toggle('active', isQris);
        document.getElementById('tabBank').classList.toggle('active', !isQris);
        if (isQris) {
            document.getElementById('paymentMethodInput').value = 'qris';
        } else {
            const checked = document.querySelector('input[name="bank_choice"]:checked');
            document.getElementById('paymentMethodInput').value = checked ? checked.value : 'bca';
        }
    }

    // Simple countdown timer
    let remaining = 23 * 3600 + 59 * 60 + 48;
    setInterval(() => {
        if (remaining <= 0) return;
        remaining--;
        const h = String(Math.floor(remaining / 3600)).padStart(2, '0');
        const m = String(Math.floor((remaining % 3600) / 60)).padStart(2, '0');
        const s = String(remaining % 60).padStart(2, '0');
        const el = document.getElementById('countdownTimer');
        if (el) el.textContent = `${h}:${m}:${s}`;
    }, 1000);
</script>
@endpush
