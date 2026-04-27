<?php

namespace Webkul\Currency\Services;

use Webkul\Currency\Models\Currency;
use Webkul\Currency\Repositories\CurrencyRepository;
use Webkul\Currency\Repositories\ExchangeRateRepository;

class CurrencyService
{
    public function __construct(
        protected CurrencyRepository $currencyRepository,
        protected ExchangeRateRepository $exchangeRateRepository,
        protected CurrencySettingsService $currencySettings,
    ) {}

    public function getBaseCurrencyCode(?string $contextCode = null): string
    {
        $id = $this->getBaseCurrencyId($contextCode);
        if ($id === null) {
            return (string) config('app.currency', 'USD');
        }
        $currency = $this->currencyRepository->find($id);
        if (! $currency) {
            return (string) config('app.currency', 'USD');
        }

        return $currency->code;
    }

    public function getDefaultCurrencyCode(?string $contextCode = null): string
    {
        $id = $this->getDefaultCurrencyId($contextCode);
        if ($id === null) {
            return (string) config('app.currency', 'USD');
        }
        $currency = $this->currencyRepository->find($id);
        if (! $currency) {
            return (string) config('app.currency', 'USD');
        }

        return $currency->code;
    }

    /**
     * @return array<int, string> ISO codes in order of the allowed list
     */
    public function getAllowedCurrencyCodes(?string $contextCode = null): array
    {
        return $this->currencySettings->getAllowedCurrencyCodes($contextCode);
    }

    public function getBaseCurrencyId(?string $contextCode = null): ?int
    {
        try {
            return $this->currencySettings->getBaseCurrencyId($contextCode);
        } catch (\Throwable) {
            return null;
        }
    }

    public function getDefaultCurrencyId(?string $contextCode = null): ?int
    {
        try {
            return $this->currencySettings->getDefaultCurrencyId($contextCode);
        } catch (\Throwable) {
            return null;
        }
    }

    public function getCurrency(mixed $code): ?Currency
    {
        if ($code === null || $code === '') {
            return null;
        }

        if ($code instanceof Currency) {
            return $code;
        }

        if (is_numeric($code)) {
            return $this->currencyRepository->find($code) ?: null;
        }

        return $this->currencyRepository->findOneByField('code', strtoupper((string) $code));
    }

    public function getExchangeRate(
        mixed $sourceCurrency,
        mixed $targetCurrency,
        ?string $contextCode = null
    ): float {
        $s = $this->resolveCurrencyId($sourceCurrency);
        $t = $this->resolveCurrencyId($targetCurrency);

        if ($s === null || $t === null) {
            throw new \InvalidArgumentException(trans('admin::app.settings.currency-service.unknown-currency'));
        }

        if ($s === $t) {
            return 1.0;
        }

        $direct = $this->findDirectMultiplier($s, $t);
        if ($direct !== null) {
            return $direct;
        }

        $base = $this->getBaseCurrencyId($contextCode);
        if ($base === null) {
            throw new \RuntimeException(trans('admin::app.settings.currency-service.no-default-currency'));
        }

        $mToBase = $this->findDirectMultiplier($s, $base);
        $mFromBase = $this->findDirectMultiplier($base, $t);
        if ($mToBase !== null && $mFromBase !== null) {
            return $mToBase * $mFromBase;
        }

        throw new \RuntimeException(trans('admin::app.settings.currency-service.missing-rate'));
    }

    public function convert(
        mixed $amount,
        mixed $targetCurrencyCode,
        mixed $sourceCurrencyCode = null,
        ?string $contextCode = null
    ): float {
        $targetId = $this->resolveCurrencyId($targetCurrencyCode);
        if ($targetId === null) {
            throw new \InvalidArgumentException(trans('admin::app.settings.currency-service.unknown-currency'));
        }

        if ($sourceCurrencyCode === null) {
            $sourceId = $this->getBaseCurrencyId($contextCode);
        } else {
            $sourceId = $this->resolveCurrencyId($sourceCurrencyCode);
        }

        if ($sourceId === null) {
            throw new \RuntimeException(trans('admin::app.settings.currency-service.no-default-currency'));
        }

        $rate = $this->getExchangeRate($sourceId, $targetId, $contextCode);
        $n = (float) $amount;

        return $n * $rate;
    }

    public function format(mixed $amount, mixed $currencyCode = null, ?string $contextCode = null): string
    {
        $currency = $this->resolveCurrencyForFormatting($currencyCode, $contextCode);
        if (! $currency) {
            $n = (float) ($amount ?? 0);

            return number_format($n, 2, '.', ',');
        }

        $decimals = (int) $currency->decimal;
        $n = (float) ($amount ?? 0);
        $formatted = number_format(
            $n,
            $decimals,
            $currency->decimal_separator,
            $currency->group_separator
        );

        return trim($currency->symbol.' '.$formatted);
    }

    public function formatPrice(
        mixed $amount,
        mixed $currencyCode = null,
        ?string $contextCode = null
    ): string {
        return $this->format($amount, $currencyCode, $contextCode);
    }

    /**
     * Returns m such that: amount in target = amount in source * m.
     */
    protected function findDirectMultiplier(int $sourceId, int $targetId): ?float
    {
        if ($sourceId === $targetId) {
            return 1.0;
        }

        $row = $this->exchangeRateRepository->findByPair($sourceId, $targetId);
        if ($row) {
            return (float) $row->rate;
        }

        $rev = $this->exchangeRateRepository->findByPair($targetId, $sourceId);
        if ($rev) {
            $r = (float) $rev->rate;

            return $r > 0 ? 1.0 / $r : null;
        }

        return null;
    }

    protected function resolveCurrencyId(mixed $ref): ?int
    {
        if ($ref === null) {
            return null;
        }

        if (is_int($ref)) {
            return $this->currencyRepository->find($ref) ? $ref : null;
        }

        if (is_string($ref) && is_numeric($ref) && ! preg_match('/^[A-Za-z]/', $ref)) {
            $i = (int) $ref;

            return $this->currencyRepository->find($i) ? $i : null;
        }

        if (is_string($ref)) {
            $c = $this->currencyRepository->findOneByField('code', strtoupper($ref));

            return $c ? (int) $c->id : null;
        }

        if ($ref instanceof Currency) {
            return (int) $ref->id;
        }

        return null;
    }

    protected function resolveCurrencyForFormatting(mixed $currencyCode, ?string $contextCode): ?Currency
    {
        if ($currencyCode === null) {
            $id = $this->getDefaultCurrencyId($contextCode);

            return $id ? $this->currencyRepository->find($id) : null;
        }

        return $this->getCurrency($currencyCode);
    }
}
