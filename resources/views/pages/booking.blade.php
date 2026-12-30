@extends('layouts.app')

@section('title', 'Formulir Pemesanan — ' . $motorcycle->name)

@section('content')
<div class="container" style="padding-top: 28px;">
    <div class="breadcrumb">
        <a href="{{ route('home') }}#katalog">Katalog</a>
        <span>/</span>
        <a href="{{ route('motor.show', $motorcycle->slug) }}">{{ $motorcycle->name }}</a>
        <span>/</span>
        <strong>Formulir Pemesanan</strong>
    </div>

    <!-- Stepper -->
    <div class="stepper">
        <div class="stepper-item active">
            <span class="stepper-circle">1</span>
            <div>
                <div class="stepper-title">Data Diri</div>
            </div>
        </div>
        <div class="stepper-item">
            <span class="stepper-circle">2</span>
            <div>
                <div class="stepper-title">Pembayaran</div>
            </div>
        </div>
        <div class="stepper-item">
            <span class="stepper-circle">3</span>
            <div>
                <div class="stepper-title">Selesai</div>
            </div>
        </div>
    </div>

    <div class="detail-grid" style="grid-template-columns: 7.5fr 4.5fr;">
        <!-- Form Card -->
        <div class="card card-pad">
            <h1 style="font-size: 28px; font-weight: 700; letter-spacing: -0.02em; margin: 0 0 4px;">Data Pemesan Unit</h1>
            <p class="text-muted" style="margin: 0 0 24px; font-size: 13.5px;">Lengkapi data diri Anda untuk pemrosesan reservasi motor.</p>

            <form action="{{ route('booking.store', $motorcycle->slug) }}" method="POST">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="customer_name">
                        <span>Nama Lengkap <span class="req">*</span></span>
                        @error('customer_name') <span class="form-error">{{ $message }}</span> @enderror
                    </label>
                    <input type="text" id="customer_name" name="customer_name" value="{{ old('customer_name') }}"
                           class="form-control @error('customer_name') is-invalid @enderror"
                           placeholder="Masukkan nama lengkap sesuai KTP" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="customer_phone">
                        <span>Nomor WhatsApp <span class="req">*</span></span>
                        @error('customer_phone') <span class="form-error">{{ $message }}</span> @enderror
                    </label>
                    <div class="flex items-center" style="border: 1px solid var(--surface-border); border-radius: var(--radius-sm); overflow: hidden; background: #fff;">
                        <span style="padding: 11px 14px; background: var(--surface-subtle); font-weight: 600; font-size: 13.5px; border-right: 1px solid var(--surface-border);">+62</span>
                        <input type="text" id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}"
                               class="form-control" style="border: 0; border-radius: 0; box-shadow: none;"
                               placeholder="812-3456-7890" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="booking_date">
                        <span>Tanggal Pembelian <span class="req">*</span></span>
                        @error('booking_date') <span class="form-error">{{ $message }}</span> @enderror
                    </label>
                    <input type="date" id="booking_date" name="booking_date"
                           value="{{ old('booking_date', now()->addDay()->format('Y-m-d')) }}"
                           min="{{ now()->format('Y-m-d') }}"
                           class="form-control @error('booking_date') is-invalid @enderror" required>
                </div>

                <div class="form-group">
                    <label class="form-label">
                        <span>Waktu Pembelian <span class="req">*</span></span>
                        <span class="text-muted" style="font-size: 11.5px; font-weight: 400;">Zona Waktu: WIB</span>
                    </label>
                    <input type="hidden" id="booking_time" name="booking_time" value="{{ old('booking_time', '10.00') }}">
                    <div class="time-slots">
                        @foreach($timeSlots as $slot)
                            <button type="button"
                                    class="time-slot {{ old('booking_time', '10.00') === $slot ? 'selected' : '' }}"
                                    onclick="selectTimeSlot('{{ $slot }}', this)">
                                {{ $slot }}
                            </button>
                        @endforeach
                    </div>
                    @error('booking_time') <span class="form-error">{{ $message }}</span> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="notes">
                        <span>Catatan</span>
                        <span class="text-muted" style="font-size: 11.5px; font-weight: 400;">Opsional</span>
                    </label>
                    <textarea id="notes" name="notes" rows="3" class="form-control" placeholder="Tambahkan pesan atau instruksi khusus bila ada...">{{ old('notes') }}</textarea>
                </div>

                <label class="flex items-center gap-2 mb-6" style="font-size: 12.5px; color: var(--text-muted); cursor: pointer;">
                    <input type="checkbox" name="privacy_agree" value="1" {{ old('privacy_agree', true) ? 'checked' : '' }} required style="accent-color: #1a1c1d; width: 16px; height: 16px;">
                    Data pribadi saya hanya digunakan untuk keperluan pemesanan unit di Reymoto.
                </label>

                <button type="submit" class="btn btn-dark btn-lg w-full">
                    Lanjut ke Pembayaran &rarr;
                </button>
                <div style="text-align: center; margin-top: 12px; font-size: 12px; color: var(--text-muted);">
                    Transaksi aman terenkripsi &amp; reservasi langsung diverifikasi
                </div>
            </form>
        </div>

        <!-- Summary Sidebar -->
        <aside class="card card-pad" style="position: sticky; top: 92px;">
            <div class="flex items-center justify-between mb-4">
                <strong style="font-size: 16px;">Ringkasan Unit Motor</strong>
                <span class="status-badge status-tersedia">{{ $motorcycle->status_label }}</span>
            </div>

            <div class="img-watermark-wrap" style="border-radius: 10px; aspect-ratio: 16/10; margin-bottom: 14px;">
                <img src="{{ $motorcycle->image_url }}" alt="{{ $motorcycle->name }}" class="cover">
                <span class="watermark-tag">REYMOTO</span>
            </div>

            <h3 style="margin: 0 0 4px; font-size: 17px; font-weight: 700;">{{ $motorcycle->name }}</h3>
            <p class="text-muted" style="margin: 0 0 16px; font-size: 12.5px;">
                {{ $motorcycle->year }} &bull; {{ $motorcycle->formatted_odometer }} &bull; {{ $motorcycle->transmission_short }}<br>
                {{ $motorcycle->plate_region }} &bull; {{ $motorcycle->location }}
            </p>

            <div style="border-top: 1px solid var(--surface-subtle); padding-top: 14px; font-size: 13px;">
                <div class="flex justify-between mb-2">
                    <span class="text-muted">Harga Unit</span>
                    <strong>{{ $motorcycle->formatted_price }}</strong>
                </div>
                <div class="flex justify-between mb-4">
                    <span class="text-muted">Biaya Tambahan</span>
                    <strong class="text-green">Rp 0 (Tanpa Biaya Tersembunyi)</strong>
                </div>
                <div style="border-top: 1px solid var(--surface-subtle); padding-top: 14px;">
                    <div class="text-muted" style="font-size: 11.5px;">Total Pembayaran</div>
                    <div class="flex items-center justify-between mt-1">
                        <span style="font-size: 26px; font-weight: 700; letter-spacing: -0.02em;">{{ $motorcycle->formatted_price }}</span>
                        <span class="dot dot-red"></span>
                    </div>
                </div>
                <div class="alert alert-info mt-4 mb-0" style="font-size: 12px;">
                    Pembayaran langsung lunas sesuai harga unit tertera.
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function selectTimeSlot(val, btn) {
        document.getElementById('booking_time').value = val;
        document.querySelectorAll('.time-slot').forEach(el => el.classList.remove('selected'));
        btn.classList.add('selected');
    }
</script>
@endpush
