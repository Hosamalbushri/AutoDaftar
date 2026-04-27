@props([
    'hasHeader'  => true,
    'hasFeature' => true,
    'hasFooter'  => true,
])

<!DOCTYPE html>

@php
    $webLocale = app()->getLocale();
    $webDirection = in_array($webLocale, ['ar', 'fa']) ? 'rtl' : 'ltr';
    $webFavicon = core()->getConfigData('general.web.appearance.favicon');
@endphp

<html
    lang="{{ $webLocale }}"
    dir="{{ $webDirection }}"
>
    <head>

        {!! view_render_event('bagisto.web.layout.head.before') !!}

        <title>{{ $title ?? '' }}</title>

        <meta charset="UTF-8">

        <meta
            http-equiv="X-UA-Compatible"
            content="IE=edge"
        >
        <meta
            http-equiv="content-language"
            content="{{ app()->getLocale() }}"
        >

        <meta
            name="viewport"
            content="width=device-width, initial-scale=1"
        >
        <meta
            name="base-url"
            content="{{ url()->to('/') }}"
        >
        <meta
            name="currency"
            content='@json(["code" => config("app.currency", "USD")])'
        >
        <meta 
            name="generator" 
            content="Bagisto"
        >

        @stack('meta')

        <link
            rel="icon"
            sizes="16x16"
            href="{{ $webFavicon ? Storage::url($webFavicon) : asset('favicon.ico') }}"
        />

        {{
            vite()->set(['src/Resources/assets/css/app.css', 'src/Resources/assets/js/app.js'], 'web')
        }}

        <link
            rel="preconnect"
            href="https://fonts.googleapis.com"
            crossorigin
        />

        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin
        />

        <link
            rel="preload" as="style"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        <link
            rel="stylesheet"
            href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=DM+Serif+Display&display=swap"
        />

        @stack('styles')

        <style>
            {!! core()->getConfigData('general.content.custom_scripts.custom_css') !!}
        </style>

        @if(core()->getConfigData('general.content.speculation_rules.enabled'))
            <script type="speculationrules">
                @json(core()->getSpeculationRules(), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
            </script>
        @endif

        {!! view_render_event('bagisto.web.layout.head.after') !!}

    </head>

    <body>
        {!! view_render_event('bagisto.web.layout.body.before') !!}

        <a
            href="#main"
            class="skip-to-main-content-link"
        >
            Skip to main content
        </a>

        <!-- Built With Bagisto -->
        <div id="app">
            <!-- Flash Message Blade Component -->
            <x-web::flash-group />

            <!-- Confirm Modal Blade Component -->
            <x-web::modal.confirm />

            @if(
                core()->getConfigData('general.gdpr.settings.enabled')
                && core()->getConfigData('general.gdpr.cookie.enabled')
            )
                <x-web::layouts.cookie />
            @endif

            {!! view_render_event('bagisto.web.layout.content.before') !!}

            @if ($hasHeader)
                <x-web::layouts.header />
            @endif

            <!-- Page Content Blade Component -->
            <main id="main" class="bg-white">
                {{ $slot }}
            </main>

            {!! view_render_event('bagisto.web.layout.content.after') !!}


            <!-- Page Footer Blade Component -->
            @if ($hasFooter)
                <x-web::layouts.footer />
            @endif
        </div>

        {!! view_render_event('bagisto.web.layout.body.after') !!}

        @stack('scripts')

        {!! view_render_event('bagisto.web.layout.vue-app-mount.before') !!}
        <script>
            window.addEventListener('load', function () {
                if (typeof app !== 'undefined') {
                    app.mount('#app');
                }
            });
        </script>

        {!! view_render_event('bagisto.web.layout.vue-app-mount.after') !!}

        <script type="text/javascript">
            {!! core()->getConfigData('general.content.custom_scripts.custom_javascript') !!}
        </script>

    </body>
</html>
