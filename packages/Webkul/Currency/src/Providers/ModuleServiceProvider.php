<?php

namespace Webkul\Currency\Providers;

use Webkul\Core\Providers\BaseModuleServiceProvider;
use Webkul\Currency\Models\Currency;
use Webkul\Currency\Models\CurrencySetting;
use Webkul\Currency\Models\ExchangeRate;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    /**
     * @var array<int, class-string>
     */
    protected $models = [
        Currency::class,
        ExchangeRate::class,
        CurrencySetting::class,
    ];
}
