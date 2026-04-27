<?php

namespace Webkul\Currency\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Webkul\Currency\Contracts\Currency as CurrencyContract;

class Currency extends Model implements CurrencyContract
{
    /**
     * @var string
     */
    protected $table = 'currencies';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'code',
        'name',
        'symbol',
        'decimals',
        'group_separator',
        'decimal_separator',
        'status',
    ];

    public function setCodeAttribute(string $code): void
    {
        $this->attributes['code'] = strtoupper($code);
    }

    /**
     * Bagisto field name: decimal.
     */
    public function getDecimalAttribute(): int
    {
        return (int) ($this->attributes['decimals'] ?? 2);
    }

    public function setDecimalAttribute(mixed $value): void
    {
        $this->attributes['decimals'] = (int) $value;
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function ratesFrom(): HasMany
    {
        return $this->hasMany(ExchangeRateProxy::modelClass(), 'source_currency_id');
    }

    public function ratesTo(): HasMany
    {
        return $this->hasMany(ExchangeRateProxy::modelClass(), 'target_currency_id');
    }
}
