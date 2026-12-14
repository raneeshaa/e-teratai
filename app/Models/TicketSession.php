<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketSession extends Model
{
    protected $fillable = [
        'visit_date',
        'start_time',
        'end_time',
        'quota',
        'booked_quota',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'is_active' => 'boolean',
            'quota' => 'integer',
            'booked_quota' => 'integer',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(TicketBooking::class);
    }

    public function availableQuota(): int
    {
        return max(0, $this->quota - $this->booked_quota);
    }
}