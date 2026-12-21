<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['paid_at', 'amount', 'proof_path', 'notes'])]
class Payment extends Model
{
    protected function casts(): array
    {
        return ['paid_at' => 'date', 'amount' => 'integer'];
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(Installment::class);
    }
}
