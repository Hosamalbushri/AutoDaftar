@php
    $employee = auth()->guard('employee')->user();
    $employeeName = $employee?->name ?: trans('web::app.header.employee');
    $employeeInitial = mb_strtoupper(mb_substr($employeeName, 0, 1));
    $webBrandColor = core()->getConfigData('general.web.appearance.brand_color') ?: '#181818';
@endphp

<div class="w-full px-4 py-4 md:hidden">
    <div class="flex items-center justify-between gap-3">
        <div class="flex min-w-0 items-center gap-3">
            <span
                class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-md text-xl font-semibold text-white"
                style="background-color: {{ $webBrandColor }};"
            >
                {{ $employeeInitial }}
            </span>

            <div class="min-w-0">
                <p class="text-base text-zinc-500">
                    @lang('web::app.header.welcome')
                </p>

                <p class="truncate text-lg font-semibold text-zinc-900">
                    {{ $employeeName }}
                </p>
            </div>
        </div>

        <div class="action-icons-group flex items-center gap-1.5">
            <button
                type="button"
                class="mobile-search-btn group inline-flex h-9 w-9 items-center justify-center rounded-[14px] border-0 text-white shadow-[0_4px_10px_rgba(0,0,0,0.02)] transition-all duration-200 [transition-timing-function:cubic-bezier(0.2,0.9,0.4,1.1)] hover:opacity-90 hover:shadow-[0_14px_26px_rgba(24,24,24,0.2)]"
                style="background-color: {{ $webBrandColor }};"
                aria-label="@lang('web::app.header.search')"
            >
                <svg class="h-5 w-5 transition group-hover:scale-105" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M14.1667 14.1667L18.3333 18.3333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    <circle cx="8.75" cy="8.75" r="5.41667" stroke="currentColor" stroke-width="1.5" />
                </svg>
            </button>

            <button
                type="button"
                class="action-icon group relative inline-flex h-9 w-9 items-center justify-center rounded-[14px] border-0 text-white shadow-[0_4px_10px_rgba(0,0,0,0.02)] transition-all duration-200 [transition-timing-function:cubic-bezier(0.2,0.9,0.4,1.1)] hover:opacity-90 hover:shadow-[0_14px_26px_rgba(24,24,24,0.2)]"
                style="background-color: {{ $webBrandColor }};"
                aria-label="@lang('web::app.header.notifications')"
            >
                <svg class="h-4 w-4 transition group-hover:scale-105" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="M10 2.5C7.92893 2.5 6.25 4.17893 6.25 6.25V8.18809C6.25 8.85432 6.02811 9.50158 5.61931 10.0277L4.53857 11.4186C3.82567 12.3361 4.47989 13.6667 5.64173 13.6667H14.3583C15.5201 13.6667 16.1743 12.3361 15.4614 11.4186L14.3807 10.0277C13.9719 9.50158 13.75 8.85432 13.75 8.18809V6.25C13.75 4.17893 12.0711 2.5 10 2.5Z" stroke="currentColor" stroke-width="1.5" />
                    <path d="M8.33301 15.8333C8.61283 16.3186 9.1374 16.6667 9.74997 16.6667C10.3625 16.6667 10.8871 16.3186 11.1669 15.8333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                </svg>

                <span class="absolute -left-1 -top-1 flex h-5 min-w-5 items-center justify-center whitespace-nowrap rounded-full border border-white bg-red-500 px-1 text-center text-[10px] font-bold leading-none text-white shadow-[0_2px_4px_rgba(0,0,0,0.12)]">
                    3
                </span>
            </button>

            <form
                action="{{ route('employee.session.destroy') }}"
                method="POST"
                @submit.prevent="const form = $event.target; $emitter.emit('open-confirm-modal', {
                    title: '{{ trans('web::app.header.logout-confirm-title') }}',
                    message: '{{ trans('web::app.header.logout-confirm-message') }}',
                    options: {
                        btnDisagree: '{{ trans('web::app.header.logout-cancel') }}',
                        btnAgree: '{{ trans('web::app.header.logout-confirm') }}'
                    },
                    agree: () => form.submit()
                })"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="action-icon group inline-flex h-9 w-9 items-center justify-center rounded-[14px] border-0 text-white shadow-[0_4px_10px_rgba(0,0,0,0.02)] transition-all duration-200 [transition-timing-function:cubic-bezier(0.2,0.9,0.4,1.1)] hover:opacity-90 hover:shadow-[0_14px_26px_rgba(24,24,24,0.2)]"
                    style="background-color: {{ $webBrandColor }};"
                    aria-label="@lang('web::app.header.logout')"
                >
                    <svg class="h-5 w-5 transition group-hover:scale-105" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M8.33337 4.16667H6.66671C5.74623 4.16667 5.00004 4.91286 5.00004 5.83333V14.1667C5.00004 15.0871 5.74623 15.8333 6.66671 15.8333H8.33337" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                        <path d="M11.6667 12.5L15 9.16667L11.6667 5.83333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M15 9.16667H8.33337" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </button>
            </form>
        </div>
    </div>
</div>
