<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Motorcycle;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function create(string $slug)
    {
        $motorcycle = Motorcycle::where('slug', $slug)->firstOrFail();

        if ($motorcycle->status !== 'tersedia') {
            return redirect()->route('motor.show', $motorcycle->slug)
                ->with('error', 'Unit ini sedang tidak tersedia untuk pemesanan baru.');
        }

        $timeSlots = ['09.00', '10.00', '11.00', '13.00', '14.00', '15.00', '16.00'];

        return view('pages.booking', compact('motorcycle', 'timeSlots'));
    }

    public function store(Request $request, string $slug)
    {
        $motorcycle = Motorcycle::where('slug', $slug)->firstOrFail();

        if ($motorcycle->status !== 'tersedia') {
            return redirect()->route('motor.show', $motorcycle->slug)
                ->with('error', 'Maaf, unit ini sudah dibooking atau terjual.');
        }

        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:25'],
            'booking_date' => ['required', 'date', 'after_or_equal:today'],
            'booking_time' => ['required', 'in:09.00,10.00,11.00,13.00,14.00,15.00,16.00'],
            'notes' => ['nullable', 'string', 'max:500'],
            'privacy_agree' => ['accepted'],
        ], [
            'customer_name.required' => 'Nama wajib diisi',
            'customer_phone.required' => 'Nomor WhatsApp wajib diisi',
            'booking_date.required' => 'Tanggal pembelian wajib diisi',
            'booking_date.after_or_equal' => 'Tanggal pembelian tidak boleh sebelum hari ini',
            'booking_time.required' => 'Pilih waktu pembelian terlebih dahulu',
            'privacy_agree.accepted' => 'Mohon setujui penggunaan data pribadi untuk pemesanan unit.',
        ]);

        $phone = preg_replace('/[^0-9]/', '', $validated['customer_phone']);
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        } elseif (!str_starts_with($phone, '62')) {
            $phone = '62' . $phone;
        }
        $formattedPhone = '+62 ' . ltrim(substr($phone, 2));

        $booking = DB::transaction(function () use ($motorcycle, $validated, $formattedPhone) {
            $nextNumber = (Booking::max('id') ?? 0) + 13;
            $code = 'RM-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            while (Booking::where('booking_code', $code)->exists()) {
                $nextNumber++;
                $code = 'RM-' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
            }

            $invoice = 'INV/' . now()->format('Ymd') . '/REY/' . str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);

            $booking = Booking::create([
                'booking_code' => $code,
                'invoice_number' => $invoice,
                'motorcycle_id' => $motorcycle->id,
                'customer_name' => $validated['customer_name'],
                'customer_phone' => $formattedPhone,
                'booking_date' => $validated['booking_date'],
                'booking_time' => $validated['booking_time'],
                'notes' => $validated['notes'] ?? null,
                'amount' => $motorcycle->sell_price,
                'payment_method' => 'qris',
                'status' => 'menunggu_pembayaran',
                'delivery_location' => 'Showroom Reymoto Cilandak',
            ]);

            $motorcycle->update(['status' => 'dibooking']);

            return $booking;
        });

        return redirect()->route('booking.payment', $booking->booking_code);
    }

    public function payment(string $bookingCode)
    {
        $booking = Booking::with('motorcycle')->where('booking_code', $bookingCode)->firstOrFail();

        return view('pages.payment', compact('booking'));
    }

    public function confirmPaymentMethod(Request $request, string $bookingCode)
    {
        $booking = Booking::with('motorcycle')->where('booking_code', $bookingCode)->firstOrFail();

        $validated = $request->validate([
            'payment_method' => ['required', 'in:qris,bca,mandiri'],
        ]);

        $booking->update([
            'payment_method' => $validated['payment_method'],
            'payment_submitted_at' => now(),
        ]);

        return redirect()->route('booking.success', $booking->booking_code);
    }

    public function success(string $bookingCode)
    {
        $booking = Booking::with('motorcycle')->where('booking_code', $bookingCode)->firstOrFail();

        return view('pages.booking-success', compact('booking'));
    }
}
