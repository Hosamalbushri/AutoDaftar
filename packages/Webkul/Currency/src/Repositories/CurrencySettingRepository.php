<?php

namespace Webkul\Currency\Repositories;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Webkul\Core\Eloquent\Repository;
use Webkul\Currency\Models\Currency;
use Webkul\Currency\Services\CurrencySettingsService;

class CurrencySettingRepository extends Repository
{
    public const DEFAULT_CONTEXT = 'default';

    /**
     * @var array<int, string>
     */
    protected $fieldSearchable = [
        'context_code',
    ];

    public function model(): string
    {
        return 'Webkul\Currency\Contracts\CurrencySetting';
    }

    public function findByContextCode(string $code)
    {
        return $this->findOneByField('context_code', strtolower($code));
    }

    public function isCurrencyReferencedInAnySetting(int $currencyId): bool
    {
        if ($this->model->newQuery()->where('base_currency_id', $currencyId)->exists()) {
            return true;
        }

        foreach ($this->model->newQuery()->get(['id', 'allowed_currency_ids']) as $row) {
            $ids = array_map('intval', (array) $row->getAttribute('allowed_currency_ids'));
            if (in_array($currencyId, $ids, true)) {
                return true;
            }
        }

        return false;
    }

    /**
     * New settings row: use the reserved `default` key when free, else a short unique code (not shown in the UI).
     */
    public function suggestNewContextCode(): string
    {
        if (! $this->model->newQuery()->where('context_code', self::DEFAULT_CONTEXT)->exists()) {
            return self::DEFAULT_CONTEXT;
        }

        do {
            $code = 'c'.bin2hex(random_bytes(3));
        } while ($this->model->newQuery()->where('context_code', $code)->exists());

        return $code;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data)
    {
        $this->assertRules($data);

        return DB::transaction(function () use ($data) {
            $row = parent::create($this->normalizePayload($data));
            $this->clearSettingsCache($row->context_code);

            return $row;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(array $data, $id)
    {
        $this->assertRules($data, (int) $id);

        return DB::transaction(function () use ($data, $id) {
            parent::update($this->normalizePayload($data), $id);
            $row = $this->findOrFail($id);
            $this->clearSettingsCache($row->context_code);

            return $row;
        });
    }

    public function delete($id)
    {
        $row = $this->findOrFail($id);
        if ((string) $row->getAttribute('context_code') === self::DEFAULT_CONTEXT) {
            throw new \RuntimeException(trans('admin::app.settings.currency-settings.cannot-delete-default-context'));
        }

        $code = (string) $row->getAttribute('context_code');

        $deleted = parent::delete($id);
        $this->clearSettingsCache($code);

        return $deleted;
    }

    public function setDefaultForContext(string $contextCode, int $currencyId): void
    {
        $setting = $this->findByContextCode($contextCode);
        if (! $setting) {
            throw new \InvalidArgumentException(trans('admin::app.settings.currency-service.unknown-context'));
        }

        $allowed = array_map('intval', (array) $setting->allowed_currency_ids);
        if (! in_array($currencyId, $allowed, true)) {
            $allowed[] = $currencyId;
        }

        $oldBase = (int) $setting->base_currency_id;
        if (! in_array($oldBase, $allowed, true)) {
            $allowed[] = $oldBase;
        }

        $data = [
            'context_code' => (string) $setting->context_code,
            'base_currency_id' => $currencyId,
            'allowed_currency_ids' => array_values(array_unique($allowed)),
            'status' => (bool) $setting->status,
        ];

        $this->assertRules($data, (int) $setting->id);
        $this->update($this->normalizePayload($data), (int) $setting->id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function assertRules(array $data, ?int $ignoreId = null): void
    {
        $baseId = (int) $data['base_currency_id'];
        $allowed = array_map('intval', (array) ($data['allowed_currency_ids'] ?? []));

        if ($baseId <= 0) {
            throw new \InvalidArgumentException(trans('admin::app.settings.currency-settings.validation.invalid-ids'));
        }

        if (! in_array($baseId, $allowed, true)) {
            throw new \InvalidArgumentException(trans('admin::app.settings.currency-settings.validation.base-must-be-allowed'));
        }

        foreach (array_unique(array_merge($allowed, [$baseId])) as $cid) {
            $c = Currency::query()->whereKey($cid)->first();
            if (! $c) {
                throw new \InvalidArgumentException(trans('admin::app.settings.currency-service.unknown-currency'));
            }
            if (! (bool) $c->getAttribute('status')) {
                throw new \InvalidArgumentException(trans('admin::app.settings.currency-settings.validation.currency-not-active', ['id' => $cid]));
            }
        }

        if (array_key_exists('context_code', $data)) {
            $code = strtolower((string) $data['context_code']);
            $q = $this->model->newQuery()->where('context_code', $code);
            if ($ignoreId !== null) {
                $q->where('id', '!=', $ignoreId);
            }
            if ($q->exists()) {
                throw new \InvalidArgumentException(trans('admin::app.settings.currency-settings.validation.duplicate-context'));
            }
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function normalizePayload(array $data): array
    {
        if (isset($data['context_code'])) {
            $data['context_code'] = strtolower((string) $data['context_code']);
        }

        if (isset($data['allowed_currency_ids']) && is_array($data['allowed_currency_ids'])) {
            $data['allowed_currency_ids'] = array_values(array_unique(array_map('intval', $data['allowed_currency_ids'])));
        }

        return $data;
    }

    protected function clearSettingsCache(string $contextCode): void
    {
        Cache::forget(CurrencySettingsService::makeCacheKey($contextCode));
    }
}
