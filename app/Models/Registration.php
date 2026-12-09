<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    protected $guarded = [];
    protected $casts = [
        'payment_status' => PaymentStatus::class,
        'checked_in_at' => 'datetime',
    ];

    public function race() { return $this->belongsTo(Race::class); }
    public function safariAddon() { return $this->belongsTo(SafariAddon::class); }
    public function payments() { return $this->hasMany(Payment::class); }

    public function balance(): int
    {
        return max(0, $this->total_amount - $this->paid_amount);
    }

    /** Recalculate paid amount and status from confirmed payments only. */
    public function refreshPaymentStatus(): void
    {
        $paid = (int) $this->payments()->where('status', 'confirmed')->sum('amount');

        $this->forceFill([
            'paid_amount' => $paid,
            'payment_status' => match (true) {
                $paid >= $this->total_amount => PaymentStatus::Paid,
                $paid > 0 => PaymentStatus::Partial,
                default => PaymentStatus::Pending,
            },
        ])->save();
    }
}
