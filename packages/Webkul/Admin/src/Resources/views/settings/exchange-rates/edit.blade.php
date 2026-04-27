<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.settings.exchange-rates.edit.title')
    </x-slot>

    <x-admin::form
        :action="route('admin.settings.exchange-rates.update', $exchangeRate->id)"
        method="PUT"
    >
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs
                        name="settings.exchange_rates.edit"
                        :entity="$exchangeRate"
                    />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.settings.exchange-rates.edit.title')
                    </div>
                </div>

                @if (bouncer()->hasPermission('settings.other_settings.exchange_rates.edit'))
                    <button
                        type="submit"
                        class="primary-button"
                    >
                        @lang('admin::app.settings.exchange-rates.edit.save-btn')
                    </button>
                @endif
            </div>

            @if ($errors->has('error'))
                <p class="text-sm text-red-600 dark:text-red-400">
                    {{ $errors->first('error') }}
                </p>
            @endif

            <div class="box-shadow rounded bg-white p-4 dark:bg-gray-900">
                <p class="mb-1 text-sm text-gray-600 dark:text-gray-400">
                    @lang('admin::app.settings.exchange-rates.form.help-rate')
                </p>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.exchange-rates.form.source')
                    </x-admin::form.control-group.label>

                    <select
                        name="source_currency_id"
                        id="source_currency_id"
                        class="w-full cursor-pointer rounded border border-gray-300 bg-white px-2.5 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                    >
                        <option value="">—</option>
                        @foreach ($currencies as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected((int) old('source_currency_id', $exchangeRate->source_currency_id) === (int) $c->id)
                            >
                                {{ $c->code }} — {{ $c->name }}
                            </option>
                        @endforeach
                    </select>

                    <x-admin::form.control-group.error control-name="source_currency_id" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.exchange-rates.form.target')
                    </x-admin::form.control-group.label>

                    <select
                        name="target_currency_id"
                        id="target_currency_id"
                        class="w-full cursor-pointer rounded border border-gray-300 bg-white px-2.5 py-2 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300"
                    >
                        <option value="">—</option>
                        @foreach ($currencies as $c)
                            <option
                                value="{{ $c->id }}"
                                @selected((int) old('target_currency_id', $exchangeRate->target_currency_id) === (int) $c->id)
                            >
                                {{ $c->code }} — {{ $c->name }}
                            </option>
                        @endforeach
                    </select>

                    <x-admin::form.control-group.error control-name="target_currency_id" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.exchange-rates.form.rate')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="rate"
                        id="exchange_rate_value"
                        :value="old('rate', $exchangeRate->rate)"
                        rules="required"
                        :label="trans('admin::app.settings.exchange-rates.form.rate')"
                    />

                    <x-admin::form.control-group.error control-name="rate" />
                </x-admin::form.control-group>
            </div>
        </div>
    </x-admin::form>
</x-admin::layouts>
