<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.settings.currencies.edit.title')
    </x-slot>

    {!! view_render_event('admin.settings.currencies.edit.form.before', ['currency' => $currency]) !!}

    <x-admin::form
        :action="route('admin.settings.currencies.update', $currency->id)"
        method="PUT"
    >
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    {!! view_render_event('admin.settings.currencies.edit.breadcrumbs.before', ['currency' => $currency]) !!}

                    <x-admin::breadcrumbs
                        name="settings.currencies.edit"
                        :entity="$currency"
                    />

                    {!! view_render_event('admin.settings.currencies.edit.breadcrumbs.after', ['currency' => $currency]) !!}

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.settings.currencies.edit.title')
                    </div>
                </div>

                <div class="flex items-center gap-x-2.5">
                    {!! view_render_event('admin.settings.currencies.edit.save_button.before', ['currency' => $currency]) !!}

                    @if (bouncer()->hasPermission('settings.other_settings.currencies.edit'))
                        <button
                            type="submit"
                            class="primary-button"
                        >
                            @lang('admin::app.settings.currencies.edit.save-btn')
                        </button>
                    @endif

                    {!! view_render_event('admin.settings.currencies.edit.save_button.after', ['currency' => $currency]) !!}
                </div>
            </div>

            @if ($errors->has('error'))
                <p class="text-sm text-red-600 dark:text-red-400">
                    {{ $errors->first('error') }}
                </p>
            @endif

            <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <p class="mb-4 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('admin::app.settings.currencies.form.general')
                </p>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.currencies.form.code')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="code"
                        id="currency_code"
                        :value="old('code', $currency->code)"
                        rules="required"
                        :label="trans('admin::app.settings.currencies.form.code')"
                        :placeholder="trans('admin::app.settings.currencies.form.code')"
                    />

                    <x-admin::form.control-group.error control-name="code" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.currencies.form.name')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="name"
                        id="currency_name"
                        :value="old('name', $currency->name)"
                        rules="required"
                        :label="trans('admin::app.settings.currencies.form.name')"
                        :placeholder="trans('admin::app.settings.currencies.form.name')"
                    />

                    <x-admin::form.control-group.error control-name="name" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.currencies.form.symbol')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="symbol"
                        id="currency_symbol"
                        :value="old('symbol', $currency->symbol)"
                        rules="required"
                        :label="trans('admin::app.settings.currencies.form.symbol')"
                        :placeholder="trans('admin::app.settings.currencies.form.symbol')"
                    />

                    <x-admin::form.control-group.error control-name="symbol" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.currencies.form.decimal')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="decimals"
                        id="currency_decimals"
                        :value="old('decimals', $currency->decimal)"
                        rules="required"
                        :label="trans('admin::app.settings.currencies.form.decimal')"
                        :placeholder="trans('admin::app.settings.currencies.form.decimal')"
                    />

                    <x-admin::form.control-group.error control-name="decimals" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.currencies.form.group-separator')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="group_separator"
                        id="group_separator"
                        :value="old('group_separator', $currency->group_separator)"
                        rules="required"
                        :label="trans('admin::app.settings.currencies.form.group-separator')"
                        :placeholder="trans('admin::app.settings.currencies.form.group-separator')"
                    />

                    <x-admin::form.control-group.error control-name="group_separator" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.currencies.form.decimal-separator')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="decimal_separator"
                        id="decimal_separator"
                        :value="old('decimal_separator', $currency->decimal_separator)"
                        rules="required"
                        :label="trans('admin::app.settings.currencies.form.decimal-separator')"
                        :placeholder="trans('admin::app.settings.currencies.form.decimal-separator')"
                    />

                    <x-admin::form.control-group.error control-name="decimal_separator" />
                </x-admin::form.control-group>

                @if ($isBase)
                    <input
                        type="hidden"
                        name="status"
                        value="1"
                    />

                    <x-admin::form.control-group class="!mb-0 flex select-none items-center gap-2.5 opacity-70">
                        <x-admin::form.control-group.control
                            type="checkbox"
                            id="status"
                            name="status"
                            value="1"
                            for="status"
                            checked
                            disabled
                        />

                        <label
                            class="text-xs font-medium text-gray-600 dark:text-gray-300"
                            for="status"
                        >
                            @lang('admin::app.settings.currencies.form.status-locked-base')
                        </label>
                    </x-admin::form.control-group>
                @else
                    <input
                        type="hidden"
                        name="status"
                        value="0"
                    />

                    <x-admin::form.control-group class="!mb-0 flex select-none items-center gap-2.5">
                        <x-admin::form.control-group.control
                            type="checkbox"
                            id="status"
                            name="status"
                            value="1"
                            for="status"
                            :checked="(bool) old('status', $currency->status)"
                        />

                        <label
                            class="cursor-pointer text-xs font-medium text-gray-600 dark:text-gray-300"
                            for="status"
                        >
                            @lang('admin::app.settings.currencies.form.status')
                        </label>
                    </x-admin::form.control-group>
                @endif
            </div>
        </div>
    </x-admin::form>

    {!! view_render_event('admin.settings.currencies.edit.form.after', ['currency' => $currency]) !!}
</x-admin::layouts>
