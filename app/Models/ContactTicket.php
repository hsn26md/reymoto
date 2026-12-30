<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContactTicket extends Model
{
    protected $fillable = [
        'ticket_code',
        'motorcycle_id',
        'name',
        'phone',
        'message',
        'status',
    ];

    public function motorcycle(): BelongsTo
    {
        return $this->belongsTo(Motorcycle::class);
    }
}
