@extends('layouts.app')

@section('title', 'Reymoto — Motor Bekas Terpercaya Jakarta')

@section('content')
<!-- HERO SECTION -->
<section class="hero-section">
    <div class="hero-grid">
        <div>
            <span class="pill-badge">
                <span class="dot dot-red"></span>
                KATALOG RESMI REYMOTO
            </span>
            <h1 class="hero-title">
                Motor bekas terpercaya,<br>
                lengkap dengan bukti <span class="text-red">surat-<br>surat asli</span>
            </h1>
            <p class="hero-sub">
                Setiap unit melewati verifikasi nomor mesin, inspeksi fisik 160 titik, dan keaslian dokumen legalitas resmi siap jalan di wilayah Jabodetabek.
            </p>
            <div class="flex items-center gap-3" style="flex-wrap: wrap;">
                <a href="#katalog" class="btn btn-dark btn-lg">Lihat Katalog</a>
                <a href="javascript:void(0)" onclick="openContactModal()" class="btn btn-white btn-lg">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#10b981" stroke-width="2.2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                    Chat WhatsApp
                </a>
            </div>
            <div class="hero-stats">
                <div>
                    <div class="hero-stat-num">160+</div>
                    <div class="hero-stat-label">Titik Inspeksi Ahli</div>
                </div>
                <div>
                    <div class="hero-stat-num">100%</div>
                    <div class="hero-stat-label">BPKB &amp; STNK Tembus</div>
                </div>
                <div>
                    <div class="hero-stat-num">0 Hari</div>
                    <div class="hero-stat-label">Langsung Serah Terima</div>
                </div>
            </div>
        </div>

        <div class="hero-showcase">
            <img src="{{ asset('images/reymoto/hero-motor.png') }}" alt="Reymoto Showroom Jakarta">
            <div style="position: absolute; inset: 0; background: linear-gradient(to top, rgba(0,0,0,0.22), transparent 50%); pointer-events: none;"></div>
            <div class="hero-float-tag">
                <span class="dot dot-green"></span>
                Ready Showroom Jakarta
            </div>
            <div class="watermark-tag" style="font-size: 16px; bottom: 14px; right: 14px;">REYMOTO</div>
        </div>
    </div>
</section>

<!-- KENAPA REYMOTO -->
<section class="section section-alt">
    <div class="container">
        <div class="section-head">
            <div>
                <div class="eyebrow">STANDARD KUALITAS</div>
                <h2 class="section-title">Kenapa Memilih Unit di Reymoto?</h2>
            </div>
            <p class="section-desc" style="text-align: right;">
                Standard kurasi ketat untuk menjamin Anda mendapatkan motor bekas siap pakai tanpa rasa cemas.
            </p>
        </div>

        <div class="pillars-grid">
            <div class="pillar-card">
                <div>
                    <div class="pillar-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"/><circle cx="12" cy="13" r="3"/></svg>
                    </div>
                    <h3>Foto asli ber-watermark</h3>
                    <p>Dokumentasi fisik langsung dari showroom tanpa manipulasi foto atau rekayasa grafis.</p>
                </div>
                <div class="pillar-foot">SHOWROOM DIRECT</div>
            </div>
            <div class="pillar-card">
                <div>
                    <div class="pillar-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                    </div>
                    <h3>Surat-surat sesuai unit</h3>
                    <p>Bukti fisik STNK, BPKB asli, dan faktur terverifikasi ke samsat sebelum unit tayang.</p>
                </div>
                <div class="pillar-foot">LEGALITAS SAH</div>
            </div>
            <div class="pillar-card">
                <div>
                    <div class="pillar-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                    </div>
                    <h3>Harga selalu terbaru</h3>
                    <p>Transparan tanpa pungutan terselubung. Total nominal yang Anda lihat adalah harga final unit.</p>
                </div>
                <div class="pillar-foot">TRANSPARAN PENUH</div>
            </div>
            <div class="pillar-card">
                <div>
                    <div class="pillar-icon">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    </div>
                    <h3>Booking &amp; bayar online</h3>
                    <p>Amankan unit favorit secara instan melalui sistem booking terpadu QRIS dan transfer aman.</p>
                </div>
                <div class="pillar-foot">INSTAN &amp; AMAN</div>
            </div>
        </div>
    </div>
</section>

<!-- KATALOG MOTOR PILIHAN -->
<section class="section" id="katalog">
    <div class="container">
        <div class="section-head" style="margin-bottom: 20px;">
            <div>
                <h2 class="section-title" style="margin-top: 0;">Katalog Motor Pilihan</h2>
                <p class="text-muted" style="margin: 4px 0 0; font-size: 13.5px;">Unit bergaransi mesin 30 hari siap jalan wilayah DKI Jakarta &amp; sekitarnya.</p>
            </div>
            <div class="text-muted flex items-center gap-2" style="font-size: 12px;">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                Update Harian: per {{ now()->format('d M Y, H:i') }} WIB
            </div>
        </div>

        <form method="GET" action="{{ route('home') }}#katalog" class="catalog-toolbar">
            <div class="brand-tabs">
                @foreach($brands as $b)
                    <a href="{{ route('home', array_filter(['brand' => $b, 'q' => $search, 'sort' => $sort !== 'terbaru' ? $sort : null])) }}#katalog"
                       class="brand-tab {{ $brand === $b ? 'active' : '' }}">
                        {{ $b }}
                    </a>
                @endforeach
            </div>

            <div class="search-sort-wrap">
                <input type="hidden" name="brand" value="{{ $brand }}">
                <input type="text" name="q" value="{{ $search }}" class="input-search" placeholder="Cari merek, tahun, cc...">
                <select name="sort" class="select-clean" onchange="this.form.submit()">
                    <option value="terbaru" {{ $sort === 'terbaru' ? 'selected' : '' }}>Urutkan: Terbaru</option>
                    <option value="harga_terendah" {{ $sort === 'harga_terendah' ? 'selected' : '' }}>Harga Terendah</option>
                    <option value="harga_tertinggi" {{ $sort === 'harga_tertinggi' ? 'selected' : '' }}>Harga Tertinggi</option>
                    <option value="tahun_terbaru" {{ $sort === 'tahun_terbaru' ? 'selected' : '' }}>Tahun Terbaru</option>
                    <option value="km_terendah" {{ $sort === 'km_terendah' ? 'selected' : '' }}>KM Terendah</option>
                </select>
            </div>
        </form>

        @if($motorcycles->isEmpty())
            <div class="card card-pad" style="text-align: center; padding: 56px 24px;">
                <h3 style="margin: 0 0 8px;">Unit Tidak Ditemukan</h3>
                <p class="text-muted" style="margin: 0 0 18px;">Belum ada motor yang cocok dengan filter <strong>{{ $brand }}</strong> {{ $search ? 'dan pencarian "'.$search.'"' : '' }} saat ini.</p>
                <a href="{{ route('home') }}#katalog" class="btn btn-dark">Lihat Semua Unit</a>
            </div>
        @else
            <div class="motor-grid">
                @foreach($motorcycles as $motor)
                    <article class="motor-card">
                        <a href="{{ route('motor.show', $motor->slug) }}" class="motor-card-img {{ $motor->status === 'terjual' ? 'is-sold' : '' }}">
                            <span class="status-badge status-{{ $motor->status }} motor-card-badge">{{ $motor->status_label }}</span>
                            <img src="{{ $motor->image_url }}" alt="{{ $motor->name }}">
                            <span class="watermark-tag">REYMOTO</span>
                        </a>
                        <div class="motor-card-body">
                            <div>
                                <a href="{{ route('motor.show', $motor->slug) }}">
                                    <h3 class="motor-card-title">{{ $motor->name }}</h3>
                                </a>
                                <p class="motor-card-meta">{{ $motor->year }} &bull; {{ $motor->formatted_odometer }} &bull; {{ $motor->transmission_short }}</p>
                            </div>
                            <div>
                                <div class="motor-card-price-label">{{ $motor->status === 'terjual' ? 'HARGA TERJUAL' : 'HARGA TUNAI' }}</div>
                                <div class="motor-card-price {{ $motor->status === 'terjual' ? 'sold' : '' }}" style="{{ $motor->status === 'dibooking' ? 'color: var(--text);' : '' }}">
                                    {{ $motor->formatted_price }}
                                </div>

                                @if($motor->status === 'tersedia')
                                    <a href="{{ route('motor.show', $motor->slug) }}" class="btn btn-dark w-full">
                                        Lihat Detail &rarr;
                                    </a>
                                @elseif($motor->status === 'dibooking')
                                    <a href="{{ route('motor.show', $motor->slug) }}" class="btn btn-subtle w-full">
                                        Unit Dibooking
                                    </a>
                                @else
                                    <a href="{{ route('motor.show', $motor->slug) }}" class="btn btn-white w-full" style="color: var(--text-muted);">
                                        Arsip Unit Terjual
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<!-- 4 LANGKAH MUDAH MEMESAN UNIT -->
<section class="section section-alt" id="cara-memesan">
    <div class="container">
        <div style="text-align: center; margin-bottom: 32px;">
            <div class="eyebrow" style="justify-content: center;">ALUR TRANSAKSI</div>
            <h2 class="section-title">4 Langkah Mudah Memesan Unit</h2>
            <p class="text-muted" style="margin: 6px 0 0; font-size: 13.5px;">Proses transparan tanpa ribet, dapat dilakukan dari rumah secara digital.</p>
        </div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-num">1</div>
                <h3>Pilih Unit Impian</h3>
                <p>Pilih unit yang Anda minati di katalog kami, cek kelengkapan spesifikasi dan foto detail surat.</p>
            </div>
            <div class="step-card">
                <div class="step-num">2</div>
                <h3>Isi Data &amp; Jadwal</h3>
                <p>Isi data diri pemesan &amp; tentukan jadwal serah terima atau inspeksi langsung ke showroom kami.</p>
            </div>
            <div class="step-card">
                <div class="step-num">3</div>
                <h3>Selesaikan Pembayaran</h3>
                <p>Bayar tanda jadi booking fisik atau pelunasan via QRIS resmi maupun transfer bank virtual account.</p>
            </div>
            <div class="step-card">
                <div class="step-num red">4</div>
                <h3>Konfirmasi &amp; Kirim</h3>
                <p>Konfirmasi instan via WhatsApp. Motor siap kami antar gratis se-DKI Jakarta bersama dokumen asli.</p>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section class="section" id="faq">
    <div class="container">
        <div class="faq-grid">
            <div>
                <div class="eyebrow">TANYA JAWAB</div>
                <h2 class="section-title" style="margin-bottom: 12px;">Pertanyaan Umum<br>Seputar Reymoto</h2>
                <p class="text-muted" style="font-size: 13.5px; margin: 0 0 14px; line-height: 1.6;">
                    Butuh klarifikasi lebih lanjut? Tim support kami selalu siap berdiskusi 7 hari dalam seminggu.
                </p>
                <a href="javascript:void(0)" onclick="openContactModal()" class="text-red fw-600" style="font-size: 13px;">
                    Konsultasi Dokumen via WhatsApp &rarr;
                </a>
            </div>

            <div class="faq-list">
                <div class="faq-item open">
                    <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                        <span>Apakah foto dan surat-surat motor asli?</span>
                        <span class="faq-chevron">&#9662;</span>
                    </button>
                    <div class="faq-a">Ya, 100% foto unit diambil langsung di showroom resmi Reymoto dengan watermark terdaftar. Dokumen fisik STNK, BPKB, dan lembar cek fisik Samsat asli wajib diserahkan saat proses serah terima unit kepada pembeli.</div>
                </div>
                <div class="faq-item">
                    <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                        <span>Bagaimana cara booking unit secara online?</span>
                        <span class="faq-chevron">&#9662;</span>
                    </button>
                    <div class="faq-a">Klik unit yang berstatus TERSEDIA, pilih tombol "Pesan Unit Ini Sekarang", lengkapi data diri dan jadwal pengambilan, lalu selesaikan pembayaran melalui QRIS atau transfer bank resmi Reymoto.</div>
                </div>
                <div class="faq-item">
                    <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                        <span>Metode pembayaran apa saja yang tersedia?</span>
                        <span class="faq-chevron">&#9662;</span>
                    </button>
                    <div class="faq-a">Kami menerima pembayaran melalui QRIS (instan semua e-wallet &amp; m-banking) serta transfer manual ke rekening resmi BCA dan Bank Mandiri atas nama PT Reymoto Motor Indonesia.</div>
                </div>
                <div class="faq-item">
                    <button type="button" class="faq-q" onclick="this.parentElement.classList.toggle('open')">
                        <span>Bagaimana jika unit yang saya inginkan sudah terjual?</span>
                        <span class="faq-chevron">&#9662;</span>
                    </button>
                    <div class="faq-a">Anda dapat melihat rekomendasi unit serupa di halaman detail atau menghubungi admin via WhatsApp untuk mendapatkan prioritas informasi saat stok baru masuk showroom.</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA BANNER -->
<section class="section" style="padding-top: 10px; padding-bottom: 0;">
    <div class="container">
        <div class="cta-banner">
            <div class="cta-accent-line"></div>
            <h2 style="font-size: 32px; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 10px;">Tertarik dengan unit kami?</h2>
            <p class="text-muted" style="max-width: 500px; margin: 0 auto 24px; font-size: 14px;">
                Temukan kendaraan harian siap pakai berkualitas tinggi tanpa kekhawatiran dokumen palsu. Kunjungi showroom atau chat kami sekarang.
            </p>
            <div class="flex items-center justify-center gap-3" style="flex-wrap: wrap;">
                <a href="#katalog" class="btn btn-dark btn-lg">Lihat Katalog</a>
                <button type="button" onclick="openContactModal()" class="btn btn-white btn-lg">Hubungi Admin</button>
            </div>
            <div class="flex items-center justify-center gap-6 mt-6 text-muted" style="font-size: 12px; flex-wrap: wrap;">
                <span class="flex items-center gap-2"><span class="dot dot-green"></span> Garansi Mesin 30 Hari</span>
                <span class="flex items-center gap-2"><span class="dot dot-green"></span> Dokumen Dijamin Sah</span>
                <span class="flex items-center gap-2"><span class="dot dot-green"></span> Antar Gratis Jabodetabek</span>
            </div>
        </div>
    </div>
</section>
@endsection
