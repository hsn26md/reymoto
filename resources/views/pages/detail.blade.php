@extends('layouts.app')

@section('title', $motorcycle->name . ' — Reymoto')
@section('contact_unit_id', $motorcycle->id)

@section('contact_unit_preview')
<div class="flex items-center gap-3 mb-4" style="padding: 12px; background: var(--surface-subtle); border-radius: 10px;">
    <img src="{{ $motorcycle->image_url }}" alt="{{ $motorcycle->name }}" style="width: 82px; height: 58px; object-fit: cover; border-radius: 7px; flex-shrink: 0;">
    <div style="min-width: 0; flex: 1;">
        <div class="flex items-center justify-between gap-2">
            <strong style="font-size: 13px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $motorcycle->name }}</strong>
            <span class="status-badge status-{{ $motorcycle->status }}" style="font-size: 9.5px; padding: 2px 7px;">{{ $motorcycle->status_label }}</span>
        </div>
        <div class="text-muted" style="font-size: 11.5px; margin: 2px 0;">{{ $motorcycle->year }} &bull; {{ $motorcycle->formatted_odometer }} &bull; {{ $motorcycle->transmission_short }}</div>
        <div class="flex items-center gap-2">
            <strong style="font-size: 14px;">{{ $motorcycle->formatted_price }}</strong>
            <span class="dot dot-red" style="width: 5px; height: 5px;"></span>
        </div>
    </div>
</div>
@endsection

@section('content')
@php
    $isSold = $motorcycle->status === 'terjual';
    $isBooked = $motorcycle->status === 'dibooking';
    $gallery = $motorcycle->gallery_urls;
@endphp

<div class="container" style="padding-top: 28px;">
    <!-- Breadcrumb -->
    <div class="flex items-center justify-between gap-3 mb-4" style="flex-wrap: wrap;">
        <div class="breadcrumb" style="margin-bottom: 0;">
            <a href="{{ route('home') }}#katalog">&larr; Katalog</a>
            <span>/</span>
            <strong>{{ $motorcycle->name }}</strong>
            @if($isSold)
                <span class="status-badge status-terjual" style="font-size: 10px; padding: 2px 8px;">TERJUAL</span>
            @endif
        </div>
        <span class="pill-badge" style="text-transform: none; letter-spacing: 0;">
            <span class="dot dot-red"></span>
            Kode Unit: <strong>{{ $motorcycle->sku }}</strong>
        </span>
    </div>

    <!-- Sold Notice Banner (Figma node 43:17) -->
    @if($isSold)
        <div class="card flex items-center justify-between gap-4 mb-6" style="padding: 14px 20px;">
            <div class="flex items-center gap-3">
                <span style="width: 30px; height: 30px; border-radius: 999px; background: var(--surface-muted); display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#1a1c1d" stroke-width="2.2"><path d="M20 6 9 17l-5-5"/></svg>
                </span>
                <span style="font-size: 13.5px;"><strong>Unit ini sudah terjual</strong> &mdash; Unit ini telah lunas dan diserahkan kepada pembeli. Silakan lihat pilihan unit serupa di bawah.</span>
            </div>
            <a href="#unit-serupa" class="text-red fw-600" style="font-size: 12.5px; white-space: nowrap;">Pilihan Alternatif &darr;</a>
        </div>
    @elseif($isBooked)
        <div class="alert mb-6" style="background: var(--amber-soft); color: var(--amber-text); border: 1px solid #fde68a;">
            <strong>Unit sedang dibooking</strong> &mdash; Ada pemesan yang sedang menyelesaikan verifikasi pembayaran. Hubungi admin untuk info antrean atau unit serupa.
        </div>
    @endif

    <!-- Main Detail Split -->
    <div class="detail-grid">
        <!-- Left Gallery -->
        <div>
            <div class="gallery-main img-watermark-wrap">
                <img id="mainGalleryImg" src="{{ $gallery[0] }}" alt="{{ $motorcycle->name }}" style="{{ $isSold ? 'filter: grayscale(0.25);' : '' }}">
                @if($isSold)
                    <span class="hero-float-tag"><span class="dot dot-gray"></span> TERJUAL</span>
                @else
                    <span class="hero-float-tag" style="top: 12px; left: 12px;">
                        <span id="galleryCounter">1 / {{ count($gallery) }} Foto Fisik</span>
                    </span>
                    <span class="hero-float-tag" style="left: auto; right: 12px; top: 12px; color: var(--red);">
                        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        Inspeksi 160 Titik Lolos
                    </span>
                @endif
                <div class="watermark-center"><span>REYMOTO</span></div>
                @if($isSold)
                    <span class="hero-float-tag" style="top: auto; bottom: 12px; left: 12px; background: rgba(17,24,39,0.72); color: #fff;">
                        <span id="galleryCounter">1 / {{ count($gallery) }} Foto Fisik</span>
                    </span>
                @endif
                <div class="watermark-tag">REYMOTO</div>
            </div>

            <div class="gallery-thumbs">
                @foreach($gallery as $idx => $imgUrl)
                    <button type="button"
                            class="gallery-thumb {{ $idx === 0 ? ($isSold ? 'sold-active' : 'active') : '' }}"
                            onclick="switchGallery('{{ $imgUrl }}', {{ $idx + 1 }}, {{ count($gallery) }}, this, {{ $isSold ? 'true' : 'false' }})">
                        <img src="{{ $imgUrl }}" alt="Foto {{ $idx + 1 }} {{ $motorcycle->name }}">
                    </button>
                @endforeach
            </div>

            @if(!$isSold)
                <div class="card flex items-center justify-between gap-3 mt-4" style="padding: 16px 20px;">
                    <div class="flex items-center gap-3">
                        <span style="width: 36px; height: 36px; border-radius: 999px; background: #fef2f2; color: var(--red); display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        </span>
                        <div>
                            <strong style="font-size: 13.5px;">Garansi Mesin &amp; Transmisi 30 Hari</strong>
                            <div class="text-muted" style="font-size: 12px;">Free ganti oli showroom pertama &amp; jaminan uang kembali jika bekas tabrak/banjir.</div>
                        </div>
                    </div>
                    <span class="text-muted">&rarr;</span>
                </div>
            @endif
        </div>

        <!-- Right Info Column -->
        <div class="flex-col gap-4">
            <div>
                <div class="flex items-center justify-between gap-2 mb-2">
                    <span class="status-badge status-{{ $motorcycle->status }}">
                        <span class="dot {{ $motorcycle->status === 'tersedia' ? 'dot-green' : ($motorcycle->status === 'dibooking' ? 'dot-amber' : 'dot-gray') }}"></span>
                        {{ $isSold ? 'TERJUAL' : ($isBooked ? 'DIBOOKING' : 'TERSEDIA DI SHOWROOM') }}
                    </span>
                    <span class="text-muted" style="font-size: 12px;">
                        {{ $isSold ? 'Kode Unit: #' . $motorcycle->sku : $motorcycle->location }}
                    </span>
                </div>
                <h1 style="font-size: 30px; font-weight: 700; letter-spacing: -0.02em; margin: 6px 0 8px; line-height: 1.18;">{{ $motorcycle->name }}</h1>
                <p class="text-muted" style="margin: 0; font-size: 13.5px;">
                    @if($isSold)
                        {{ $motorcycle->year }} &bull; {{ $motorcycle->formatted_odometer }} &bull; {{ $motorcycle->transmission_short }} &bull; Plat {{ $motorcycle->plate_region }}
                    @else
                        {{ $motorcycle->description }}
                    @endif
                </p>
            </div>

            <!-- Price Card -->
            <div class="card card-pad" style="background: var(--surface-subtle); border: 1px solid var(--surface-border);">
                <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text-muted);">
                    {{ $isSold ? 'HARGA PENJUALAN' : 'HARGA TUNAI OTR JAKARTA' }}
                </div>
                <div class="flex items-center justify-between gap-3" style="margin: 4px 0 6px;">
                    <div style="font-size: 32px; font-weight: 700; letter-spacing: -0.03em; color: {{ $isSold ? '#9ca3af' : 'var(--text)' }}; {{ $isSold ? 'text-decoration: line-through;' : '' }}">
                        {{ $motorcycle->formatted_price }}
                    </div>
                    @if($isSold)
                        <span style="font-size: 12px; font-weight: 700; color: var(--text-muted);">(LUNAS)</span>
                    @elseif($motorcycle->is_negotiable)
                        <span class="text-red fw-700" style="font-size: 12px;">Nego Halus</span>
                    @endif
                </div>
                <p class="text-muted" style="margin: 0; font-size: 12.5px;">
                    @if($isSold)
                        Transaksi selesai pada harga final tanpa biaya tambahan.
                    @else
                        Estimasi angsuran mulai <strong>{{ $motorcycle->installment_estimate }}</strong> via rekanan leasing resmi.
                    @endif
                </p>
            </div>

            <!-- Transparency Checklist -->
            <div class="flex-col gap-2">
                @if(!$isSold)
                    <div style="font-size: 11px; font-weight: 700; letter-spacing: 0.05em; text-transform: uppercase; color: var(--text); margin-bottom: 2px;">STANDAR TRANSPARANSI REYMOTO</div>
                @endif
                <div class="flex items-start gap-2" style="padding: {{ $isSold ? '3px 0' : '10px 12px' }}; background: {{ $isSold ? 'transparent' : '#fff' }}; border-radius: 8px; border: {{ $isSold ? '0' : '1px solid var(--surface-subtle)' }};">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e10600" stroke-width="2.4" style="margin-top: 2px; flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div style="font-size: 13px;">
                        <strong>Foto Asli Ber-watermark Showroom</strong>
                        @if(!$isSold)<div class="text-muted" style="font-size: 11.5px;">Unit difoto langsung di studio Reymoto, 100% tanpa editan cacat body.</div>@endif
                    </div>
                </div>
                <div class="flex items-start gap-2" style="padding: {{ $isSold ? '3px 0' : '10px 12px' }}; background: {{ $isSold ? 'transparent' : '#fff' }}; border-radius: 8px; border: {{ $isSold ? '0' : '1px solid var(--surface-subtle)' }};">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e10600" stroke-width="2.4" style="margin-top: 2px; flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div style="font-size: 13px;">
                        <strong>Surat-Surat Sesuai Unit &amp; Tervalidasi</strong>
                        @if(!$isSold)<div class="text-muted" style="font-size: 11.5px;">STNK, BPKB, dan Faktur telah dicek Samsat Polda Metro Jaya bebas sengketa.</div>@endif
                    </div>
                </div>
                <div class="flex items-start gap-2" style="padding: {{ $isSold ? '3px 0' : '10px 12px' }}; background: {{ $isSold ? 'transparent' : '#fff' }}; border-radius: 8px; border: {{ $isSold ? '0' : '1px solid var(--surface-subtle)' }};">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#e10600" stroke-width="2.4" style="margin-top: 2px; flex-shrink: 0;"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    <div style="font-size: 13px;">
                        <strong>Katalog Resmi Reymoto Jakarta</strong>
                        @if(!$isSold)<div class="text-muted" style="font-size: 11.5px;">Garansi keaslian transaksi, pembayaran hanya melalui rekening resmi PT Reymoto.</div>@endif
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex-col gap-2 mt-2">
                @if($motorcycle->status === 'tersedia')
                    <a href="{{ route('booking.create', $motorcycle->slug) }}" class="btn btn-dark btn-lg w-full">
                        Pesan Unit Ini Sekarang
                    </a>
                    <button type="button" onclick="openContactModal()" class="btn btn-wa btn-lg w-full">
                        WhatsApp Admin (Fast Response)
                    </button>
                    <div class="flex justify-between text-muted mt-2" style="font-size: 11.5px;">
                        <span>Respon rata-rata: &lt; 5 menit</span>
                        <span>Unit standby di {{ $motorcycle->location }}</span>
                    </div>
                @else
                    <span class="btn btn-disabled btn-lg w-full">
                        Pesan Unit (Tidak Tersedia)
                    </span>
                    <button type="button" onclick="openContactModal()" class="btn btn-wa btn-lg w-full">
                        Tanya Unit Serupa ke Admin
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Specs Section -->
    <section style="margin-top: 48px;">
        @if($isSold)
            <div class="flex items-center justify-between mb-4">
                <h2 style="font-size: 22px; font-weight: 700; margin: 0;">Daftar Spesifikasi &amp; Dokumen</h2>
                <span class="text-muted" style="font-size: 11px; font-weight: 600; letter-spacing: 0.05em;">HISTORI TERVERIFIKASI</span>
            </div>
            <div class="docs-grid">
                <div class="card card-pad">
                    <div class="text-muted fw-700 mb-4" style="font-size: 11px; letter-spacing: 0.06em;">SPESIFIKASI MEKANIKAL</div>
                    <div class="flex-col gap-2">
                        <div class="spec-row"><span>Tahun Perakitan</span><strong>{{ $motorcycle->year }}</strong></div>
                        <div class="spec-row"><span>Odometer</span><strong>{{ $motorcycle->formatted_odometer }}</strong></div>
                        <div class="spec-row"><span>Warna Body</span><strong>{{ $motorcycle->color }}</strong></div>
                        <div class="spec-row"><span>Kapasitas Mesin</span><strong>{{ $motorcycle->engine_cc_short }}</strong></div>
                        <div class="spec-row"><span>Tipe Transmisi</span><strong>{{ $motorcycle->transmission }}</strong></div>
                    </div>
                </div>
                <div class="card card-pad">
                    <div class="text-muted fw-700 mb-4" style="font-size: 11px; letter-spacing: 0.06em;">LEGALITAS &amp; SURAT KENDARAAN</div>
                    <div class="flex-col gap-2">
                        <div class="spec-row"><span>Plat Nomor</span><strong>{{ $motorcycle->plate_region }}</strong></div>
                        <div class="spec-row"><span>Status STNK</span><strong>{{ $motorcycle->tax_status }}</strong></div>
                        <div class="spec-row"><span>Kelengkapan</span><strong>{{ $motorcycle->completeness }}</strong></div>
                    </div>
                    <div class="alert alert-info mt-4 mb-0">
                        <div>
                            <strong style="color: var(--text);">Status Dokumen</strong>
                            <div style="font-size: 12px;">Surat lengkap (STNK, BPKB, Faktur) telah diserahterimakan kepada pembeli sah.</div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="flex items-center justify-between mb-4" style="flex-wrap: wrap; gap: 10px;">
                <div>
                    <div class="eyebrow">LEMBAR VERIFIKASI</div>
                    <h2 style="font-size: 24px; font-weight: 700; margin: 2px 0 0;">Spesifikasi Detail &amp; Kondisi Riil</h2>
                </div>
                <span class="pill-badge" style="text-transform: none; letter-spacing: 0;">Servis Rutin Bengkel Resmi</span>
            </div>
            <div class="spec-grid-2">
                <div class="spec-row"><span>Tahun Perakitan</span><strong>{{ $motorcycle->year }}</strong></div>
                <div class="spec-row"><span>Odometer Tercatat</span><strong>{{ $motorcycle->formatted_odometer }} (Asli Tanpa Reset)</strong></div>
                <div class="spec-row"><span>Warna Body</span><strong>{{ $motorcycle->color }}</strong></div>
                <div class="spec-row"><span>Tipe Transmisi</span><strong>{{ $motorcycle->transmission }}</strong></div>
                <div class="spec-row"><span>Kapasitas Mesin</span><strong>{{ $motorcycle->engine_cc }}</strong></div>
                <div class="spec-row"><span>Status Pajak STNK</span><strong class="text-green">{{ $motorcycle->tax_status }}</strong></div>
                <div class="spec-row"><span>Plat Nomor Wilayah</span><strong>{{ $motorcycle->plate_region }}</strong></div>
                <div class="spec-row"><span>Kelengkapan Kunci</span><strong>{{ $motorcycle->key_info }}</strong></div>
            </div>

            <!-- Bukti Surat-Surat Asli -->
            <div style="margin-top: 48px;">
                <h2 style="font-size: 22px; font-weight: 700; margin: 0 0 6px;">Bukti Surat-Surat Asli</h2>
                <p class="text-muted" style="font-size: 12.5px; margin: 0 0 18px;">Data pribadi pemilik (NIK/Nama Lengkap/Alamat Rumah) disamarkan demi keamanan dan kepatuhan privasi hukum.</p>

                <div class="docs-grid">
                    <div class="doc-card">
                        <div class="doc-img img-watermark-wrap">
                            <img src="{{ asset($motorcycle->stnk_image ?? 'images/reymoto/stnk-sample.png') }}" alt="Bukti STNK {{ $motorcycle->name }}">
                            <span class="hero-float-tag" style="background: rgba(17,24,39,0.75); color: #fff; font-size: 10px;">Privasi Terlindungi</span>
                            <div class="watermark-center"><span style="font-size: 20px;">REYMOTO DOKUMEN ASLI</span></div>
                            <span class="hero-float-tag" style="top: auto; bottom: 10px; left: auto; right: 10px; font-size: 10px;">STNK Asli Polda Metro Jaya</span>
                        </div>
                        <div class="doc-body">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <strong style="font-size: 15px;">Surat Tanda Nomor Kendaraan (STNK)</strong>
                                <span class="status-badge status-tersedia" style="font-size: 10px;">Valid &amp; Pajak Aktif</span>
                            </div>
                            <p class="text-muted" style="font-size: 12.5px; margin: 0 0 10px;">Masa berlaku pajak tahunan aktif {{ $motorcycle->tax_status }}. Siap cek fisik Samsat saat serah terima.</p>
                            <div class="doc-kv"><span class="text-muted">Nomor Rangka:</span><strong>{{ $motorcycle->frame_number }} (Sesuai Fisik)</strong></div>
                            <div class="doc-kv"><span class="text-muted">Nomor Mesin:</span><strong>{{ $motorcycle->engine_number }} (Tembus Inspeksi)</strong></div>
                        </div>
                    </div>

                    <div class="doc-card">
                        <div class="doc-img img-watermark-wrap">
                            <img src="{{ asset($motorcycle->bpkb_image ?? 'images/reymoto/bpkb-sample.png') }}" alt="Bukti BPKB {{ $motorcycle->name }}">
                            <span class="hero-float-tag" style="background: rgba(17,24,39,0.75); color: #fff; font-size: 10px;">Privasi Terlindungi</span>
                            <div class="watermark-center"><span style="font-size: 20px;">REYMOTO DOKUMEN ASLI</span></div>
                            <span class="hero-float-tag" style="top: auto; bottom: 10px; left: auto; right: 10px; font-size: 10px;">BPKB &amp; Faktur Siap di Showroom</span>
                        </div>
                        <div class="doc-body">
                            <div class="flex items-center justify-between gap-2 mb-2">
                                <strong style="font-size: 15px;">Buku Kepemilikan (BPKB &amp; Faktur)</strong>
                                <span class="status-badge status-tersedia" style="font-size: 10px;">Buku Asli Siap Serah</span>
                            </div>
                            <p class="text-muted" style="font-size: 12.5px; margin: 0 0 10px;">Dokumen BPKB lengkap beserta Faktur Pembelian Asli APM dan Surat Keterangan Registrasi.</p>
                            <div class="doc-kv"><span class="text-muted">Status Kepemilikan:</span><strong>{{ $motorcycle->ownership_status }}</strong></div>
                            <div class="doc-kv"><span class="text-muted">Faktur &amp; NIK APM:</span><strong>Lengkap &amp; Tersedia Fisik</strong></div>
                        </div>
                    </div>
                </div>

                <div class="card flex items-center justify-between gap-4 mt-4" style="padding: 18px 22px; flex-wrap: wrap;">
                    <div class="flex items-center gap-3">
                        <span style="width: 38px; height: 38px; border-radius: 10px; background: #fef2f2; color: var(--red); display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </span>
                        <div>
                            <strong style="font-size: 14px;">Jaminan Bebas Kasus Hukum &amp; Pengoplosan</strong>
                            <div class="text-muted" style="font-size: 12.5px;">Reymoto memberikan garansi buyback 100% jika unit terbukti bersengketa hukum atau bermasalah di Samsat.</div>
                        </div>
                    </div>
                    <button type="button" onclick="openContactModal()" class="btn btn-white btn-sm">Cek Fisik di Showroom</button>
                </div>
            </div>
        @endif
    </section>

    <!-- Similar Units -->
    @if($similarUnits->isNotEmpty())
        <section style="margin-top: 56px;" id="unit-serupa">
            <div class="section-head" style="margin-bottom: 20px;">
                <div>
                    <div class="eyebrow">REKOMENDASI</div>
                    <h2 style="font-size: 26px; font-weight: 700; margin: 2px 0 0;">Unit Serupa untuk Anda</h2>
                </div>
                <span class="text-muted" style="font-size: 13px;">Pilihan motor siap kirim dengan spesifikasi setara</span>
            </div>

            <div class="motor-grid">
                @foreach($similarUnits as $sim)
                    <article class="motor-card">
                        <a href="{{ route('motor.show', $sim->slug) }}" class="motor-card-img">
                            <span class="status-badge status-{{ $sim->status }} motor-card-badge">{{ $sim->status_label }}</span>
                            <img src="{{ $sim->image_url }}" alt="{{ $sim->name }}">
                            <span class="watermark-tag">REYMOTO</span>
                        </a>
                        <div class="motor-card-body">
                            <div>
                                <h3 class="motor-card-title">{{ $sim->name }}</h3>
                                <p class="motor-card-meta">{{ $sim->year }} &bull; {{ $sim->formatted_odometer }} &bull; {{ $sim->transmission_short }}</p>
                            </div>
                            <div class="mt-4">
                                <div class="flex items-center justify-between mb-2">
                                    <span style="font-size: 10.5px; font-weight: 600; color: var(--text-muted); text-transform: uppercase;">HARGA TOTAL</span>
                                    <strong style="font-size: 18px;">{{ $sim->formatted_price }}</strong>
                                </div>
                                <a href="{{ route('motor.show', $sim->slug) }}" class="btn btn-dark w-full">Lihat Detail</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function switchGallery(url, index, total, btn, isSold) {
        document.getElementById('mainGalleryImg').src = url;
        const counter = document.getElementById('galleryCounter');
        if (counter) counter.textContent = index + ' / ' + total + ' Foto Fisik';
        document.querySelectorAll('.gallery-thumb').forEach(el => {
            el.classList.remove('active', 'sold-active');
        });
        btn.classList.add(isSold ? 'sold-active' : 'active');
    }
</script>
@endpush
