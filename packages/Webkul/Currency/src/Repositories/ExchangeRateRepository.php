<?php

namespace Webkul\Currency\Repositories;

use Webkul\Core\Eloquent\Repository;
use Webkul\Currency\Models\ExchangeRate;

class ExchangeRateRepository extends Repository
{
    /**
     * @var array<int, string>
     */
    protected $fieldSearchable = [
        'rate',
    ];

    public function model(): string
    {
        return 'Webkul\Currency\Contracts\ExchangeRate';
    }

    /**
     * Direct rate row: amount in target = amount in source * rate.
     */
    public function findByPair(int $sourceCurrencyId, int $targetCurrencyId): ?ExchangeRate
    {
        /** @var ExchangeRate|null $row */
        $row = $this->model
            ->newQuery()
            ->where('source_currency_id', $sourceCurrencyId)
            ->where('target_currency_id', $targetCurrencyId)
            ->first();

        return $row;
    }

    public function isCurrencyUsedInAnyRate(int $currencyId): bool
    {
        return $this->model
            ->newQuery()
            ->where('source_currency_id', $currencyId)
            ->orWhere('target_currency_id', $currencyId)
            ->exists();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data)
    {
        $this->assertPairRules($data);

        if ($this->findByPair((int) $data['source_currency_id'], (int) $data['target_currency_id'])) {
            throw new \InvalidArgumentException(trans('admin::app.settings.exchange-rates.duplicate-pair'));
        }

        return parent::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data, $id)
    {
        $this->assertPairRules($data);

        $s = (int) $data['source_currency_id'];
        $t = (int) $data['target_currency_id'];
        $existing = $this->findByPair($s, $t);
        if ($existing && (int) $existing->id !== (int) $id) {
            throw new \InvalidArgumentException(trans('admin::app.settings.exchange-rates.duplicate-pair'));
        }

        return parent::update($data, $id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function assertPairRules(array $data): void
    {
        if ((int) $data['source_currency_id'] === (int) $data['target_currency_id']) {
            throw new \InvalidArgumentException(trans('admin::app.settings.exchange-rates.same-currency'));
        }

        if ((float) $data['rate'] <= 0) {
            throw new \InvalidArgumentException(trans('admin::app.settings.exchange-rates.rate-positive'));
        }
    }
}
