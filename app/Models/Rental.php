<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Rental extends Model
{
    protected $fillable = [
        'registration_number',
        'user_id',
        'land_id',
        'responsible_name',
        'nik',
        'business_name',
        'business_category',
        'phone',
        'email',
        'start_date',
        'duration_months',
        'duration_days',
        'estimated_total',
        'plan_description',
        'status',
        'manager_note',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'submitted_at' => 'datetime',
            'duration_months' => 'integer',
            'duration_days' => 'integer',
            'estimated_total' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function land(): BelongsTo
    {
        return $this->belongsTo(Land::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(RentalDocument::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(RentalStatusHistory::class)
            ->with('changedBy')
            ->orderBy('created_at');
    }
    public function getStatusLabelAttribute(): string
    {
        return [
            'draft' => 'Draft',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            'disetujui' => 'Disetujui',
            'ditolak' => 'Ditolak',
        ][$this->status] ?? $this->status;
    }
}