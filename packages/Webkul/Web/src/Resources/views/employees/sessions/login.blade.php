<x-web::layouts :has-header="false" :has-footer="false">
    @php
        $webLogo = core()->getConfigData('general.web.appearance.logo_image');
    @endphp

    <x-slot:title>
        @lang('web::app.employee.login.title')
    </x-slot>

    <div class="py-16">
        <div class="container mx-auto px-4">
            <div class="mx-auto w-full max-w-md rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
                @if ($webLogo)
                    <div class="mb-5 flex justify-center">
                        <img
                            src="{{ Storage::url($webLogo) }}"
                            alt="{{ config('app.name') }}"
                            class="h-14 w-auto object-contain"
                        >
                    </div>
                @endif

                <h1 class="mb-2 text-2xl font-semibold text-zinc-900">
                    @lang('web::app.employee.login.title')
                </h1>

                <p class="mb-6 text-sm text-zinc-600">
                    @lang('web::app.employee.login.description')
                </p>

                <x-web::form
                    :action="route('employee.session.store')"
                    method="POST"
                >
                    <x-web::form.control-group>
                        <x-web::form.control-group.label class="required">
                            @lang('web::app.employee.login.login-field')
                        </x-web::form.control-group.label>

                        <x-web::form.control-group.control
                            type="text"
                            name="login"
                            :value="old('login')"
                            rules="required"
                            :label="trans('web::app.employee.login.login-field')"
                            :placeholder="trans('web::app.employee.login.login-placeholder')"
                        />

                        <x-web::form.control-group.error control-name="login" />
                    </x-web::form.control-group>

                    <x-web::form.control-group>
                        <x-web::form.control-group.label class="required">
                            @lang('web::app.employee.login.password')
                        </x-web::form.control-group.label>

                        <x-web::form.control-group.control
                            type="password"
                            name="password"
                            rules="required|min:6"
                            :label="trans('web::app.employee.login.password')"
                            :placeholder="trans('web::app.employee.login.password')"
                        />

                        <x-web::form.control-group.error control-name="password" />
                    </x-web::form.control-group>

                    <div class="mb-6 flex items-center gap-2.5">
                        <input
                            id="remember"
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="h-4 w-4 rounded border-zinc-300 text-navyBlue focus:ring-navyBlue"
                        />

                        <label
                            for="remember"
                            class="text-sm text-zinc-700"
                        >
                            @lang('web::app.employee.login.remember')
                        </label>
                    </div>

                    <button
                        class="primary-button w-full justify-center"
                        aria-label="{{ trans('web::app.employee.login.submit-btn') }}"
                    >
                        @lang('web::app.employee.login.submit-btn')
                    </button>
                </x-web::form>
            </div>
        </div>
    </div>
</x-web::layouts>
