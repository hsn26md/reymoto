<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'is_active',
        'can_manage_units',
        'can_manage_transactions',
        'can_view_finance',
        'joined_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'can_manage_units' => 'boolean',
            'can_manage_transactions' => 'boolean',
            'can_view_finance' => 'boolean',
            'joined_at' => 'date',
        ];
    }

    public function isOwner(): bool
    {
        return $this->role === 'pemilik';
    }

    public function canViewFinance(): bool
    {
        return $this->isOwner() || $this->can_view_finance;
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $initials = '';
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(mb_substr($part, 0, 1));
        }
        return $initials ?: 'RM';
    }
}
