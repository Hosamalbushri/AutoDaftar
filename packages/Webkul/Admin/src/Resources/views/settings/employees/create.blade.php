<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.settings.employees.create.title')
    </x-slot>

    <x-admin::form
        :action="route('admin.settings.employees.store')"
        method="POST"
    >
        <div class="flex flex-col gap-4">
            <div class="scroll-reactive-sticky sticky top-[60px] z-[1000] flex items-center justify-between rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm shadow-sm dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300">
                <div class="flex flex-col gap-2">
                    <x-admin::breadcrumbs name="settings.employees.create" />

                    <div class="text-xl font-bold dark:text-white">
                        @lang('admin::app.settings.employees.create.title')
                    </div>
                </div>

                @if (bouncer()->hasPermission('settings.user.employees.create'))
                    <button
                        type="submit"
                        class="primary-button"
                    >
                        @lang('admin::app.settings.employees.create.save-btn')
                    </button>
                @endif
            </div>

            <div class="box-shadow rounded-lg border border-gray-300 bg-white p-4 dark:border-gray-800 dark:bg-gray-900">
                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.employees.form.name')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="name"
                        :value="old('name')"
                        rules="required"
                        :label="trans('admin::app.settings.employees.form.name')"
                        :placeholder="trans('admin::app.settings.employees.form.name')"
                    />

                    <x-admin::form.control-group.error control-name="name" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.employees.form.email')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="email"
                        name="email"
                        :value="old('email')"
                        rules="required|email"
                        :label="trans('admin::app.settings.employees.form.email')"
                        :placeholder="trans('admin::app.settings.employees.form.email')"
                    />

                    <x-admin::form.control-group.error control-name="email" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.settings.employees.form.phone')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="phone"
                        :value="old('phone')"
                        :label="trans('admin::app.settings.employees.form.phone')"
                        :placeholder="trans('admin::app.settings.employees.form.phone')"
                    />

                    <x-admin::form.control-group.error control-name="phone" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label class="required">
                        @lang('admin::app.settings.employees.form.password')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="password"
                        name="password"
                        rules="required|min:6"
                        :label="trans('admin::app.settings.employees.form.password')"
                        :placeholder="trans('admin::app.settings.employees.form.password')"
                    />

                    <x-admin::form.control-group.error control-name="password" />
                </x-admin::form.control-group>

                <x-admin::form.control-group>
                    <x-admin::form.control-group.label>
                        @lang('admin::app.settings.employees.form.position')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="text"
                        name="position"
                        :value="old('position')"
                        :label="trans('admin::app.settings.employees.form.position')"
                        :placeholder="trans('admin::app.settings.employees.form.position')"
                    />

                    <x-admin::form.control-group.error control-name="position" />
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
                        :checked="old('status', true)"
                    />

                    <label
                        class="cursor-pointer text-xs font-medium text-gray-600 dark:text-gray-300"
                        for="status"
                    >
                        @lang('admin::app.settings.employees.form.status')
                    </label>
                </x-admin::form.control-group>
            </div>
        </div>
    </x-admin::form>
</x-admin::layouts>
