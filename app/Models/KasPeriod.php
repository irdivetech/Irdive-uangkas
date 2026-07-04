<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasPeriod extends Model
{
    protected $fillable = [
        'name',
        'start_date',
        'end_date',
        'amount_due',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
            'is_active'  => 'boolean',
            'amount_due' => 'decimal:2',
        ];
    }

    // ── Relations ──────────────────────────────────────────────────────────────
    public function kasPayments()
    {
        return $this->hasMany(KasPayment::class, 'period_id');
    }

    // ── Helpers ────────────────────────────────────────────────────────────────
    public function getPaidCountAttribute(): int
    {
        return $this->kasPayments()->where('status', 'paid')->count();
    }

    public function getUnpaidCountAttribute(): int
    {
        return $this->kasPayments()->where('status', 'unpaid')->count();
    }

    public function getTotalCollectedAttribute(): float
    {
        return (float) $this->kasPayments()
            ->where('status', 'paid')
            ->count() * (float) $this->amount_due;
    }
}
