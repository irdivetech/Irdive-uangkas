<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KasPayment extends Model
{
    protected $fillable = [
        'user_id',
        'period_id',
        'total_paid',
        'status',
        'last_paid_at',
    ];

    protected function casts(): array
    {
        return [
            'last_paid_at' => 'datetime',
        ];
    }

    // ── Relations ──────────────────────────────────────────────────────────────
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function period()
    {
        return $this->belongsTo(KasPeriod::class, 'period_id');
    }
}
