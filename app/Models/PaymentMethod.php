<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use \App\Models\Concerns\PreservesRecords;

    use HasFactory;
    protected $fillable = [];
    protected $casts = [
        'countries' => 'array',
        'parameter' => 'array',
        'min_usd' => 'float',
        'max_usd' => 'float',
        'fee_usd' => 'float',
        'fee_pct' => 'float',
        'is_local' => 'boolean',
    ];

    protected $appends = ['inputs'];

    public function getInputsAttribute()
    {
        return $this->parameter;
    }

    /**
     * Currencies that have no local payout rail of their own (or are pegged to
     * USD). These are treated as USD for display and validation purposes.
     */
    public function getDisplayCurrencyAttribute()
    {
        if (!$this->is_local) {
            return 'USD';
        }

        return strtoupper($this->currency ?: 'USD');
    }

    /**
     * True when the user should enter the payout amount in the method's local
     * currency instead of USD.
     */
    public function getPaysInLocalCurrencyAttribute()
    {
        return $this->is_local && strtoupper((string) $this->currency) !== '' && strtoupper((string) $this->currency) !== 'USD';
    }

    protected $guarded = [];
}
