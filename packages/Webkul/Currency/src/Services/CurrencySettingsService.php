<?php

namespace Webkul\Currency\Services;

use Illuminate\Support\Facades\Cache;
use Webkul\Currency\Models\CurrencySetting;
use Webkul\Currency\Repositories\CurrencySettingRepository;

/**
 * Resolves Bagisto-style channel currency settings (per context_code) with cache.
 */
class CurrencySettingsService
{
    /**
     * Cache TTL in seconds.
     */
    protected int $ttl = 3600;

    public function __construct(
        protected CurrencySettingRepository $currencySettingRepository
    ) {}

    public static function makeCacheKey(string $contextCode): string
    {
        return 'currency.settings.resolved.v1.'.strtolower($contextCode);
    }

    public function clearCache(?string $contextCode = null): void
    {
        if ($contextCode !== null) {
            Cache::forget(self::makeCacheKey($contextCode));

            return;
        }

        foreach (CurrencySetting::query()->pluck('context_code') as $code) {
            Cache::forget(self::makeCacheKey((string) $code));
        }
    }

    public function resolveContextCode(?string $contextCode): string
    {
        if ($contextCode !== null && $contextCode !== '') {
            return strtolower($contextCode);
        }

        $fromConfig = config('currency.default_context_code');

        return is_string($fromConfig) && $fromConfig !== ''
            ? strtolower($fromConfig)
            : CurrencySettingRepository::DEFAULT_CONTEXT;
    }

    /**
     * @return array{base_currency_id: int, default_currency_id: int, allowed_currency_ids: array<int, int>, status: bool, context_code: string}
     */
    public function getResolved(?string $contextCode = null): array
    {
        $code = $this->resolveContextCode($contextCode);

        return Cache::remember(self::makeCacheKey($code), $this->ttl, function () use ($code) {
            $row = $this->currencySettingRepository->findByContextCode($code);
            if (! $row) {
                $row = $this->currencySettingRepository->findByContextCode(CurrencySettingRepository::DEFAULT_CONTEXT);
            }
            if ($row && ! (bool) $row->status && $code !== CurrencySettingRepository::DEFAULT_CONTEXT) {
                $row = $this->currencySettingRepository->findByContextCode(CurrencySettingRepository::DEFAULT_CONTEXT) ?: $row;
            }
            if (! $row) {
                throw new \RuntimeException(trans('admin::app.settings.currency-service.no-currency-settings'));
            }

            $allowed = array_map('intval', (array) $row->allowed_currency_ids);
            $baseId = (int) $row->base_currency_id;

            return [
                'context_code' => (string) $row->context_code,
                'base_currency_id' => $baseId,
                'default_currency_id' => $baseId,
                'allowed_currency_ids' => array_values(array_unique($allowed)),
                'status' => (bool) $row->status,
            ];
        });
    }

    public function getBaseCurrencyId(?string $contextCode = null): ?int
    {
        try {
            $r = $this->getResolved($contextCode);

            return (int) $r['base_currency_id'];
        } catch (\Throwable) {
            return null;
        }
    }

    public function getDefaultCurrencyId(?string $contextCode = null): ?int
    {
        return $this->getBaseCurrencyId($contextCode);
    }

    /**
     * @return array<int, string>
     */
    public function getAllowedCurrencyCodes(?string $contextCode = null): array
    {
        try {
            $r = $this->getResolved($contextCode);
        } catch (\Throwable) {
            return [];
        }
        $ids = $r['allowed_currency_ids'];
        if ($ids === []) {
            return [];
        }

        $rows = \Webkul\Currency\Models\Currency::query()
            ->whereIn('id', $ids)
            ->where('status', true)
            ->orderBy('code')
            ->pluck('code', 'id')
            ->all();

        $codes = [];
        foreach ($ids as $id) {
            if (isset($rows[$id])) {
                $codes[] = (string) $rows[$id];
            }
        }

        return $codes;
    }

    public function isContextActive(?string $contextCode = null): bool
    {
        return (bool) $this->getResolved($contextCode)['status'];
    }
}
