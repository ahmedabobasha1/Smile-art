<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">

<head>
    <x-website.partials._head :seoHandler="$seoHandler ?? ''" />
</head>

<body>
    <div id="wrapper " class="counter-scroll">

        <x-website.partials._top-header />

        <x-website.partials._navbar />
        <!-- main-content -->
        <div class="main-content">
            <!-- start Page Content -->
            {{ $slot }}
            <!-- end Page Content -->
            <!-- start footer -->
            <x-website.partials._footer />
            <!-- end footer -->
        </div>

        <x-website.partials._social-icon />

        <!-- prograss
            ============================================== -->
        <div class="progress-wrap">
            <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
                <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98"
                    style="transition: stroke-dashoffset 10ms linear; stroke-dasharray: 307.919, 307.919; stroke-dashoffset: 307.919;">
                </path>
            </svg>
        </div>
        <!-- End prograss -->


        <!-- mobile-nav -->
        <x-website.partials._mobile />

        <!-- javascript libraries -->
        <x-website.partials._script />

        {{-- Google Tag Manager (noscript) --}}
        @if (config('settings.google_tag_manager_id'))
            <noscript><iframe
                    src="https://www.googletagmanager.com/ns.html?id={{ config('settings.google_tag_manager_id') }}"
                    height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
        @endif
        {{-- End Google Tag Manager (noscript) --}}

        @stack('scripts')

    </div>









</body>

</html>
