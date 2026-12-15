<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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

    protected $casts = [
        'start_date' => 'date',
        'submitted_at' => 'datetime',
        'duration_months' => 'integer',
        'duration_days' => 'integer',
        'estimated_total' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function land()
    {
        return $this->belongsTo(Land::class);
    }

    public function documents()
    {
        return $this->hasMany(RentalDocument::class);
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
