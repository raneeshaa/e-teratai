<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Land extends Model
{
    protected $fillable = ['code','name','zone','description','area','dimension','power_va',
        'monthly_price','min_duration_months','status','available_at'];

    protected $casts = ['available_at' => 'date'];

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return ['tersedia' => 'Tersedia', 'disewa' => 'Sedang Disewa', 'pemeliharaan' => 'Pemeliharaan'][$this->status] ?? $this->status;
    }
}