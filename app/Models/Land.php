<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Land extends Model
{
    protected $fillable = [
        'code',
        'name',
        'zone',
        'description',
        'area',
        'dimension',
        'power_va',
        'monthly_price',
        'daily_price',
        'min_duration_months',
        'min_duration_days',
        'status',
        'available_at',
    ];

    protected function casts(): array
    {
        return [
            'available_at' => 'date',
            'area' => 'integer',
            'power_va' => 'integer',
            'monthly_price' => 'integer',
            'daily_price' => 'integer',
            'min_duration_months' => 'integer',
            'min_duration_days' => 'integer',
        ];
    }

    public function rentals(): HasMany
    {
        return $this->hasMany(Rental::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return [
            'tersedia' => 'Tersedia',
            'disewa' => 'Sedang Disewa',
            'pemeliharaan' => 'Pemeliharaan',
        ][$this->status] ?? $this->status;
    }
}