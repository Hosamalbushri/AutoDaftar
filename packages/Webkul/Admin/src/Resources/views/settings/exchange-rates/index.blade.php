<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.settings.exchange-rates.index.title')
    </x-slot>

    <div class="flex flex-col gap-4">
        <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                {!! view_render_event('admin.settings.exchange-rates.index.breadcrumbs.before') !!}

                <x-admin::breadcrumbs name="settings.exchange_rates" />

                {!! view_render_event('admin.settings.exchange-rates.index.breadcrumbs.after') !!}

                <div class="text-xl font-bold dark:text-white">
                    @lang('admin::app.settings.exchange-rates.index.title')
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                {!! view_render_event('admin.settings.exchange-rates.index.create_button.before') !!}

                @if (bouncer()->hasPermission('settings.other_settings.exchange_rates.create'))
                    <a
                        href="{{ route('admin.settings.exchange-rates.create') }}"
                        class="primary-button"
                    >
                        @lang('admin::app.settings.exchange-rates.index.create-btn')
                    </a>
                @endif

                {!! view_render_event('admin.settings.exchange-rates.index.create_button.after') !!}
            </div>
        </div>

        {!! view_render_event('admin.settings.exchange-rates.index.datagrid.before') !!}

        <x-admin::datagrid :src="route('admin.settings.exchange-rates.index')">
        </x-admin::datagrid>

        {!! view_render_event('admin.settings.exchange-rates.index.datagrid.after') !!}
    </div>
</x-admin::layouts>
