<?php

namespace Webkul\Currency\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Currency\Contracts\ExchangeRate as ExchangeRateContract;

class ExchangeRate extends Model implements ExchangeRateContract
{
    /**
     * @var string
     */
    protected $table = 'currency_exchange_rates';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'source_currency_id',
        'target_currency_id',
        'rate',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rate' => 'decimal:12',
        ];
    }

    public function sourceCurrency(): BelongsTo
    {
        return $this->belongsTo(CurrencyProxy::modelClass(), 'source_currency_id');
    }

    public function targetCurrency(): BelongsTo
    {
        return $this->belongsTo(CurrencyProxy::modelClass(), 'target_currency_id');
    }
}
