<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'booking_code',
        'invoice_number',
        'motorcycle_id',
        'customer_name',
        'customer_phone',
        'booking_date',
        'booking_time',
        'notes',
        'amount',
        'payment_method',
        'payment_submitted_at',
        'status',
        'confirmed_by',
        'confirmed_at',
        'delivery_location',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'payment_submitted_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }

    public function confirmer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'confirmed_by');
    }

    public function getFormattedAmountAttribute(): string
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    public function getCustomerInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->customer_name));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(mb_substr($part, 0, 1));
        }
        return $initials ?: 'CS';
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'qris' => 'QRIS (Instan)',
            'bca' => 'Transfer BCA',
            'mandiri' => 'Transfer Mandiri',
            default => strtoupper($this->payment_method),
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu_pembayaran' => 'Menunggu Pembayaran',
            'dikonfirmasi' => 'Dikonfirmasi',
            'dibatalkan' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }
}
