<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

#[Fillable(['name', 'creditor', 'monthly_amount', 'tenor_months', 'start_date', 'notes'])]
class Installment extends Model
{
    protected function casts(): array
    {
        return ['start_date' => 'date', 'monthly_amount' => 'integer', 'tenor_months' => 'integer'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderBy('paid_at')->orderBy('id');
    }

    public function total(): int
    {
        return $this->monthly_amount * $this->tenor_months;
    }

    public function paid(): int
    {
        return (int) $this->payments->sum('amount');
    }

    public function remaining(): int
    {
        return max($this->total() - $this->paid(), 0);
    }

    public function isPaidOff(): bool
    {
        return $this->remaining() === 0;
    }

    /** Months covered so far: counted by money paid, so partial/double payments stay accurate. */
    public function monthsPaid(): int
    {
        return min(intdiv($this->paid(), $this->monthly_amount), $this->tenor_months);
    }

    public function nextDue(): ?Carbon
    {
        return $this->isPaidOff() ? null : $this->start_date->copy()->addMonthsNoOverflow($this->monthsPaid());
    }
}
