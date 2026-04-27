<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.settings.currency-settings.edit.title')
    </x-slot>

    @php
        $oldAllowed = old('allowed_currency_ids', $allowed);
        $oldAllowed = is_array($oldAllowed) ? array_map('intval', $oldAllowed) : [];
    @endphp

    <x-admin::form
        :action="route('admin.settings.currency-settings.update', $setting->id)"
        method="PUT"
    >
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs
                        name="settings.currency_settings.edit"
                        :entity="$setting"
                    />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.settings.currency-settings.edit.title')
                    </div>
                </div>

                @if (bouncer()->hasPermission('settings.other_settings.currency_settings.edit'))
                    <button
                        type="submit"
                        class="primary-button"
                    >
                        @lang('admin::app.settings.currency-settings.edit.save-btn')
                    </button>
                @endif
            </div>

            @if ($errors->has('error'))
                <p class="text-sm text-red-600 dark:text-red-400">
                    {{ $errors->first('error') }}
                </p>
            @endif

            <div class="box-shadow w-full max-w-2xl rounded bg-white p-4 dark:bg-gray-900">
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.currency-settings.form.base')
                    </x-admin::form.control-group.label>

                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">
                        @lang('admin::app.settings.currency-settings.form.base-help')
                    </p>

                    <x-admin::form.control-group.control
                        type="select"
                        name="base_currency_id"
                        id="base_currency_id"
                        rules="required"
                        :value="old('base_currency_id', $setting->base_currency_id)"
                        :label="trans('admin::app.settings.currency-settings.form.base')"
                    >
                        <option value="">—</option>
                        @foreach ($currencies as $c)
                            <option value="{{ $c->id }}">
                                {{ $c->code }} — {{ $c->name }}
                            </option>
                        @endforeach
                    </x-admin::form.control-group.control>

                    <x-admin::form.control-group.error control-name="base_currency_id" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.settings.currency-settings.form.allowed')
                    </x-admin::form.control-group.label>

                    <div class="mb-2 flex max-h-48 flex-col gap-1 overflow-y-auto rounded-md border border-gray-300 p-2 dark:border-gray-800">
                        @foreach ($currencies as $c)
                            <x-admin::form.control-group class="!mb-0 flex select-none items-center gap-2.5">
                                <x-admin::form.control-group.control
                                    type="checkbox"
                                    :id="'allowed-currency-'.$c->id"
                                    name="allowed_currency_ids[]"
                                    :value="$c->id"
                                    :for="'allowed-currency-'.$c->id"
                                    :checked="in_array((int) $c->id, $oldAllowed, true)"
                                />

                                <label
                                    class="cursor-pointer text-sm font-normal text-gray-800 dark:text-gray-300"
                                    for="allowed-currency-{{ $c->id }}"
                                >
                                    {{ $c->code }} — {{ $c->name }}
                                </label>
                            </x-admin::form.control-group>
                        @endforeach
                    </div>

                    <x-admin::form.control-group.error control-name="allowed_currency_ids" />
                </x-admin::form.control-group>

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
                        :checked="(bool) old('status', $setting->status)"
                    />

                    <label
                        class="cursor-pointer text-sm font-normal text-gray-800 dark:text-gray-300"
                        for="status"
                    >
                        @lang('admin::app.settings.currency-settings.form.status')
                    </label>
                </x-admin::form.control-group>
            </div>
        </div>
    </x-admin::form>
</x-admin::layouts>
