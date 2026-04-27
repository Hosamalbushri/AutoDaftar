<?php

namespace Webkul\Core;

use Carbon\Carbon;
use Illuminate\Support\Collection;
use Webkul\Core\Repositories\CoreConfigRepository;
use Webkul\Core\Repositories\CountryRepository;
use Webkul\Core\Repositories\CountryStateRepository;

class Core
{
    /**
     * The Krayin version.
     *
     * @var string
     */
    const KRAYIN_VERSION = '2.2.0';

    /**
     * Create a new instance.
     *
     * @return void
     */
    public function __construct(
        protected CountryRepository $countryRepository,
        protected CoreConfigRepository $coreConfigRepository,
        protected CountryStateRepository $countryStateRepository
    ) {}

    /**
     * Get the version number of the Krayin.
     *
     * @return string
     */
    public function version()
    {
        return static::KRAYIN_VERSION;
    }

    /**
     * Retrieve all timezones.
     */
    public function timezones(): array
    {
        $timezones = [];

        foreach (timezone_identifiers_list() as $timezone) {
            $timezones[$timezone] = $timezone;
        }

        return $timezones;
    }

    /**
     * Retrieve all locales.
     */
    public function locales(): array
    {
        $options = [];

        foreach (config('app.available_locales') as $key => $title) {
            $options[] = [
                'title' => $title,
                'value' => $key,
            ];
        }

        return $options;
    }

    /**
     * Ids of currencies that are active in the app (allowed list from currency settings, or all active if unset).
     *
     * @return array<int, int>
     */
    public function getActiveCurrencyIds(): array
    {
        if (! class_exists(\Webkul\Currency\Models\Currency::class)) {
            return [];
        }

        if (class_exists(\Webkul\Currency\Services\CurrencySettingsService::class)) {
            try {
                $ids = app(\Webkul\Currency\Services\CurrencySettingsService::class)
                    ->getResolved()['allowed_currency_ids'] ?? [];
            } catch (\Throwable) {
                $ids = [];
            }

            if ($ids === []) {
                $ids = \Webkul\Currency\Models\Currency::query()
                    ->where('status', true)
                    ->pluck('id')
                    ->all();
            } else {
                $ids = array_map('intval', $ids);
            }
        } else {
            $ids = \Webkul\Currency\Models\Currency::query()
                ->where('status', true)
                ->pluck('id')
                ->all();
        }

        return array_values(array_filter(array_map('intval', $ids)));
    }

    /**
     * All active {@see \Webkul\Currency\Models\Currency} models (for dropdowns, lists, labels).
     *
     * @return Collection<int, \Webkul\Currency\Models\Currency>
     */
    public function getCurrencies(): Collection
    {
        if (! class_exists(\Webkul\Currency\Models\Currency::class)) {
            return new Collection;
        }

        $ids = $this->getActiveCurrencyIds();
        if ($ids === []) {
            return new Collection;
        }

        return \Webkul\Currency\Models\Currency::query()
            ->whereIn('id', $ids)
            ->where('status', true)
            ->orderBy('code')
            ->get();
    }

    /**
     * Default (display) currency id from Currency module settings. Null if package missing or not configured.
     */
    public function getDefaultCurrencyId(): ?int
    {
        if (! class_exists(\Webkul\Currency\Services\CurrencyService::class)) {
            return null;
        }
        $id = app(\Webkul\Currency\Services\CurrencyService::class)->getDefaultCurrencyId();

        return $id === null ? null : (int) $id;
    }

    /**
     * Default (display) currency ISO 4217 code. Falls back to `config('app.currency')` when the module is absent.
     */
    public function getDefaultCurrencyCode(): string
    {
        if (! class_exists(\Webkul\Currency\Services\CurrencyService::class)) {
            return (string) config('app.currency', 'USD');
        }

        return app(\Webkul\Currency\Services\CurrencyService::class)->getDefaultCurrencyCode();
    }

    /**
     * Base / reference currency id (conversion anchor), or null.
     */
    public function getBaseCurrencyId(): ?int
    {
        if (! class_exists(\Webkul\Currency\Services\CurrencyService::class)) {
            return null;
        }
        $id = app(\Webkul\Currency\Services\CurrencyService::class)->getBaseCurrencyId();

        return $id === null ? null : (int) $id;
    }

    /**
     * Base / reference currency ISO code.
     */
    public function getBaseCurrencyCode(): string
    {
        if (! class_exists(\Webkul\Currency\Services\CurrencyService::class)) {
            return (string) config('app.currency', 'USD');
        }

        return app(\Webkul\Currency\Services\CurrencyService::class)->getBaseCurrencyCode();
    }

    /**
     * Default {@see \Webkul\Currency\Models\Currency} model for UI labels, product price context, etc.
     */
    public function getDefaultCurrency(): ?\Webkul\Currency\Models\Currency
    {
        if (! class_exists(\Webkul\Currency\Models\Currency::class)) {
            return null;
        }

        $id = $this->getDefaultCurrencyId();
        if ($id === null) {
            return null;
        }

        return \Webkul\Currency\Models\Currency::query()->find($id);
    }

    /**
     * Active currencies for system configuration (select options). Uses {@see getCurrencies()}.
     */
    public function currenciesOptions(): array
    {
        return $this->getCurrencies()
            ->map(fn ($currency) => [
                'title' => $currency->code.' - '.$currency->name,
                'value' => (string) $currency->id,
            ])
            ->all();
    }

    /**
     * Retrieve all countries.
     *
     * @return Collection
     */
    public function countries()
    {
        return $this->countryRepository->all();
    }

    /**
     * Returns country name by code.
     */
    public function country_name(string $code): string
    {
        $country = $this->countryRepository->findOneByField('code', $code);

        return $country ? $country->name : '';
    }

    /**
     * Returns state name by code.
     */
    public function state_name(string $code): string
    {
        $state = $this->countryStateRepository->findOneByField('code', $code);

        return $state ? $state->name : $code;
    }

    /**
     * Retrieve all country states.
     *
     * @return Collection
     */
    public function states(string $countryCode)
    {
        return $this->countryStateRepository->findByField('country_code', $countryCode);
    }

    /**
     * Retrieve all grouped states by country code.
     *
     * @return Collection
     */
    public function groupedStatesByCountries()
    {
        $collection = [];

        foreach ($this->countryStateRepository->all() as $state) {
            $collection[$state->country_code][] = $state->toArray();
        }

        return $collection;
    }

    /**
     * Retrieve all grouped states by country code.
     *
     * @return Collection
     */
    public function findStateByCountryCode($countryCode = null, $stateCode = null)
    {
        $collection = [];

        $collection = $this->countryStateRepository->findByField([
            'country_code' => $countryCode,
            'code' => $stateCode,
        ]);

        if (count($collection)) {
            return $collection->first();
        } else {
            return false;
        }
    }

    /**
     * Create singleton object through single facade.
     *
     * @param  string  $className
     * @return mixed
     */
    public function getSingletonInstance($className)
    {
        static $instances = [];

        if (array_key_exists($className, $instances)) {
            return $instances[$className];
        }

        return $instances[$className] = app($className);
    }

    /**
     * Format date
     *
     * @return string
     */
    public function formatDate($date, $format = 'd M Y h:iA')
    {
        return Carbon::parse($date)->format($format);
    }

    /**
     * Week range.
     *
     * @param  string  $date
     * @param  int  $day
     * @return string
     */
    public function xWeekRange($date, $day)
    {
        $ts = strtotime($date);

        if (! $day) {
            $start = (date('D', $ts) == 'Sun') ? $ts : strtotime('last sunday', $ts);

            return date('Y-m-d', $start);
        } else {
            $end = (date('D', $ts) == 'Sat') ? $ts : strtotime('next saturday', $ts);

            return date('Y-m-d', $end);
        }
    }

    /**
     * Return currency symbol from currency code.
     *
     * @param  float  $price
     * @return string
     */
    public function currencySymbol($code)
    {
        $formatter = new \NumberFormatter(app()->getLocale().'@currency='.$code, \NumberFormatter::CURRENCY);

        return $formatter->getSymbol(\NumberFormatter::CURRENCY_SYMBOL);
    }

    /**
     * Format price with base currency symbol. This method also give ability to encode
     * the base currency symbol and its optional.
     *
     * @param  float  $price
     * @return string
     */
    public function formatBasePrice($price)
    {
        if (is_null($price)) {
            $price = 0;
        }

        $formatter = new \NumberFormatter(app()->getLocale(), \NumberFormatter::CURRENCY);

        return $formatter->formatCurrency($price, config('app.currency'));
    }

    /**
     * Format a monetary amount using a specific currency (model id, ISO code, or app default).
     */
    public function formatPriceAmount(mixed $amount, mixed $currency = null): string
    {
        if (is_null($amount) || $amount === '') {
            $amount = 0.0;
        } else {
            $amount = (float) $amount;
        }

        if (class_exists(\Webkul\Currency\Services\CurrencyService::class)) {
            if ($currency instanceof \Webkul\Currency\Models\Currency) {
                return app(\Webkul\Currency\Services\CurrencyService::class)->formatPrice(
                    $amount,
                    $currency->code
                );
            }

            if (is_numeric($currency)) {
                $model = \Webkul\Currency\Models\Currency::query()->find($currency);
                if ($model) {
                    return app(\Webkul\Currency\Services\CurrencyService::class)->formatPrice(
                        $amount,
                        $model->code
                    );
                }
            } elseif (is_string($currency) && strlen($currency) >= 3) {
                return app(\Webkul\Currency\Services\CurrencyService::class)->formatPrice(
                    $amount,
                    strtoupper($currency)
                );
            }

            return app(\Webkul\Currency\Services\CurrencyService::class)->formatPrice($amount, null);
        }

        $code = config('app.currency');
        $formatter = new \NumberFormatter(app()->getLocale(), \NumberFormatter::CURRENCY);

        return $formatter->formatCurrency($amount, $code);
    }

    /**
     * Get the config field.
     */
    public function getConfigField(string $fieldName): ?array
    {
        return system_config()->getConfigField($fieldName);
    }

    /**
     * Retrieve information for configuration.
     */
    public function getConfigData(string $field): mixed
    {
        return system_config()->getConfigData($field);
    }
}
