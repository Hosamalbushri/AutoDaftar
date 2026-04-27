<?php

namespace Webkul\Currency\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Webkul\Currency\Contracts\CurrencySetting as CurrencySettingContract;

class CurrencySetting extends Model implements CurrencySettingContract
{
    /**
     * @var string
     */
    protected $table = 'currency_settings';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'context_code',
        'base_currency_id',
        'allowed_currency_ids',
        'status',
    ];

    public function setContextCodeAttribute(string $value): void
    {
        $this->attributes['context_code'] = strtolower($value);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'allowed_currency_ids' => 'array',
            'status' => 'boolean',
        ];
    }

    public function baseCurrency(): BelongsTo
    {
        return $this->belongsTo(CurrencyProxy::modelClass(), 'base_currency_id');
    }
}
