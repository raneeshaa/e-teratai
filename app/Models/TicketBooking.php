<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketBooking extends Model
{
        protected $fillable = [
        'order_code',
        'user_id',
        'ticket_session_id',
        'buyer_name',
        'buyer_phone',
        'buyer_email',
        'visitor_category',
        'notes',
        'quantity',
        'unit_price',
        'total_amount',
        'payment_status',
        'payment_reference',
        'snap_token',
        'paid_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ticketSession(): BelongsTo
    {
        return $this->belongsTo(TicketSession::class);
    }

    public function eTickets(): HasMany
    {
        return $this->hasMany(
            ETicket::class,
            'ticket_booking_id'
        );
    }
}