<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Loan extends Model
{
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'release_date' => 'date',
        ];
    }

    public function debtor(): BelongsTo
    {
        return $this->belongsTo(Debtor::class);
    }

    public function paymentSchedules(): HasMany
    {
        return $this->hasMany(PaymentSchedule::class);
    }

    // loan -> payment_schedules -> paid_payment_schedules -> payment
    public function payments(): Builder
    {
        return Payment::query()->whereHas(
            'paidPaymentSchedules.paymentSchedule',
            fn (Builder $query) => $query->where('loan_id', $this->id)
        );
    }

    public function getBalanceAttribute()
    {
        return $this->paymentSchedules->sum('balance');
    }
}