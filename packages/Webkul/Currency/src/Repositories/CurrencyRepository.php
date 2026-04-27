<?php

namespace Webkul\Currency\Repositories;

use Illuminate\Support\Facades\DB;
use Webkul\Core\Eloquent\Repository;
use Webkul\Currency\Services\CurrencySettingsService;

class CurrencyRepository extends Repository
{
    /**
     * @var array<int, string>
     */
    protected $fieldSearchable = [
        'code',
        'name',
        'symbol',
    ];

    public function __construct(
        \Illuminate\Container\Container $app,
        protected ExchangeRateRepository $exchangeRateRepository,
        protected CurrencySettingRepository $currencySettingRepository,
        protected CurrencySettingsService $currencySettingsService
    ) {
        parent::__construct($app);
    }

    public function model(): string
    {
        return 'Webkul\Currency\Contracts\Currency';
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data)
    {
        return parent::create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data, $id)
    {
        $currency = $this->findOrFail($id);

        $baseId = $this->currencySettingsService
            ->getBaseCurrencyId(CurrencySettingRepository::DEFAULT_CONTEXT);

        if ($baseId === (int) $currency->id
            && array_key_exists('status', $data)
            && ! $data['status']) {
            throw new \RuntimeException(trans('admin::app.settings.currencies.cannot-disable-default'));
        }

        return DB::transaction(function () use ($data, $id) {
            parent::update($data, $id);

            return $this->findOrFail($id);
        });
    }

    public function delete($id)
    {
        if ($this->currencySettingRepository->isCurrencyReferencedInAnySetting((int) $id)) {
            throw new \RuntimeException(trans('admin::app.settings.currencies.delete-used-in-settings'));
        }

        if ($this->exchangeRateRepository->isCurrencyUsedInAnyRate((int) $id)) {
            throw new \RuntimeException(trans('admin::app.settings.currencies.delete-used-in-rates'));
        }

        return parent::delete($id);
    }

    public function toggleStatus(int $id): bool
    {
        $currency = $this->findOrFail($id);
        $willDeactivate = (bool) $currency->status === true;
        if ($willDeactivate
            && $this->currencySettingRepository->isCurrencyReferencedInAnySetting((int) $id)) {
            throw new \RuntimeException(trans('admin::app.settings.currencies.cannot-disable-in-settings'));
        }

        $currency->update(['status' => ! $currency->status]);

        return (bool) $currency->fresh()->status;
    }
}
