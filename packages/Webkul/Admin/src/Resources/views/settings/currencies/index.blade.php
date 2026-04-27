<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.settings.currencies.index.title')
    </x-slot>

    <div class="flex flex-col gap-4">
        <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
            <div class="flex flex-col gap-2">
                {!! view_render_event('admin.settings.currencies.index.breadcrumbs.before') !!}

                <x-admin::breadcrumbs name="settings.currencies" />

                {!! view_render_event('admin.settings.currencies.index.breadcrumbs.after') !!}

                <div class="text-xl font-bold dark:text-white">
                    @lang('admin::app.settings.currencies.index.title')
                </div>
            </div>

            <div class="flex items-center gap-x-2.5">
                {!! view_render_event('admin.settings.currencies.index.create_button.before') !!}

                @if (bouncer()->hasPermission('settings.other_settings.currencies.create'))
                    <a
                        href="{{ route('admin.settings.currencies.create') }}"
                        class="primary-button"
                    >
                        @lang('admin::app.settings.currencies.index.create-btn')
                    </a>
                @endif

                {!! view_render_event('admin.settings.currencies.index.create_button.after') !!}
            </div>
        </div>

        {!! view_render_event('admin.settings.currencies.index.datagrid.before') !!}

        <x-admin::datagrid :src="route('admin.settings.currencies.index')">
        </x-admin::datagrid>

        {!! view_render_event('admin.settings.currencies.index.datagrid.after') !!}
    </div>
</x-admin::layouts>
