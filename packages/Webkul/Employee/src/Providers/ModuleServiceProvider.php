<?php

namespace Webkul\Employee\Providers;

use Webkul\Core\Providers\BaseModuleServiceProvider;
use Webkul\Employee\Models\Employee;

class ModuleServiceProvider extends BaseModuleServiceProvider
{
    protected $models = [
        Employee::class,
    ];
}
