<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $all = Booking::all();
        $counts = [
            'semua' => $all->count(),
            'menunggu_pembayaran' => $all->where('status', 'menunggu_pembayaran')->count(),
            'dikonfirmasi' => $all->where('status', 'dikonfirmasi')->count(),
            'dibatalkan' => $all->where('status', 'dibatalkan')->count(),
        ];

        $totalOmset = $all->whereIn('status', ['menunggu_pembayaran', 'dikonfirmasi'])->sum('amount');

        $query = Booking::with('motorcycle');
        $status = $request->query('status', 'semua');
        if (in_array($status, ['menunggu_pembayaran', 'dikonfirmasi', 'dibatalkan'], true)) {
            $query->where('status', $status);
        }

        $method = $request->query('method', 'semua');
        if (in_array($method, ['qris', 'bca', 'mandiri'], true)) {
            $query->where('payment_method', $method);
        }

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('booking_code', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_phone', 'like', "%{$search}%")
                    ->orWhereHas('motorcycle', fn ($m) => $m->where('name', 'like', "%{$search}%"));
            });
        }

        $bookings = $query->orderBy('created_at', 'desc')->orderBy('id', 'desc')->get();

        return view('admin.transactions.index', compact(
            'bookings',
            'counts',
            'totalOmset',
            'status',
            'method',
            'search'
        ));
    }

    public function confirm(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'dikonfirmasi',
                'confirmed_by' => Auth::id(),
                'confirmed_at' => now(),
            ]);

            if ($booking->motorcycle) {
                $booking->motorcycle->update([
                    'status' => 'terjual',
                    'stock' => 0,
                    'sold_at' => now(),
                ]);
            }
        });

        return redirect()->route('admin.transactions.index')
            ->with('success', "Pembayaran untuk {$booking->booking_code} berhasil dikonfirmasi. Unit otomatis ditandai Terjual di katalog publik.");
    }

    public function cancel(Booking $booking)
    {
        DB::transaction(function () use ($booking) {
            $booking->update([
                'status' => 'dibatalkan',
            ]);

            if ($booking->motorcycle && $booking->motorcycle->status === 'dibooking') {
                $booking->motorcycle->update([
                    'status' => 'tersedia',
                    'stock' => 1,
                ]);
            }
        });

        return redirect()->route('admin.transactions.index')
            ->with('success', "Pesanan {$booking->booking_code} telah dibatalkan.");
    }

    public function export(): StreamedResponse
    {
        $bookings = Booking::with('motorcycle')->orderBy('id', 'desc')->get();

        return response()->streamDownload(function () use ($bookings) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Kode Booking', 'Invoice', 'Nama Pemesan', 'WhatsApp', 'Unit Motor', 'Tanggal', 'Waktu', 'Metode', 'Nominal', 'Status']);
            foreach ($bookings as $b) {
                fputcsv($handle, [
                    $b->booking_code,
                    $b->invoice_number,
                    $b->customer_name,
                    $b->customer_phone,
                    $b->motorcycle?->name ?? '-',
                    $b->booking_date?->format('Y-m-d'),
                    $b->booking_time . ' WIB',
                    $b->payment_method_label,
                    $b->amount,
                    $b->status_label,
                ]);
            }
            fclose($handle);
        }, 'rekap-transaksi-reymoto.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
