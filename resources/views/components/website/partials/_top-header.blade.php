<div class="top-bar">
    <div class="tf-container w-lg">
        <div class="top-bar-inner">
            <a href="{{ route('website.home') }}" class="site-logo">
                <img class="logo_top-bar" alt="{{ config('configrations.site_name') }}" width="292" height="48"
                    src="{{ Path::FooterLogo() }}">
            </a>
            <div class="info">
                <div class="item d-flex gap_12 align-items-center">
                    <div class="icon">
                        <i class=" icon-PhoneCall"></i>
                    </div>
                    <div class="content">
                        <p class="text-caption-2 mb_4">{{ __('website.have_any_question') }}</p>
                        <span class="text-title fw-6 text_primary-color"><a href="tel:{{ $fullPhone }}"
                                class="link">{{ $phone }}</a></span>
                    </div>
                </div>
                <div class="item d-flex gap_12 align-items-center">
                    <div class="icon">
                        <i class="icon-EnvelopeSimple"></i>
                    </div>
                    <div class="content">
                        <p class="text-caption-2 mb_4">{{ __('website.email') }}</p>
                        <span class="text-title fw-6 text_primary-color"><a
                                href="mailto:{{ config('settings.site_email') }}"
                                class="link">{{ config('settings.site_email') }}</a></span>
                    </div>
                </div>
                <div class="item d-flex gap_12 align-items-center">
                    <ul class="social d-flex align-items-center gap_24">
                        @if (config('settings.site_facebook'))
                            <li><a href="{{ config('settings.site_facebook') }}" target="_blank"
                                    class="icon-FacebookLogo"></a></li>
                        @endif
                        @if (config('settings.site_twitter'))
                            <li><a href="{{ config('settings.site_twitter') }}" target="_blank" class="icon-XLogo"></a>
                            </li>
                        @endif
                        @if (config('settings.site_instagram'))
                            <li><a href="{{ config('settings.site_instagram') }}" target="_blank"
                                    class="icon-InstagramLogo"></a></li>
                        @endif
                        @if (config('settings.site_youtube'))
                            <li><a href="{{ config('settings.site_youtube') }}" target="_blank"
                                    class="icon-YoutubeLogo"></a></li>
                        @endif
                        @if (config('settings.site_tiktok'))
                            <li><a href="{{ config('settings.site_tiktok') }}" target="_blank"
                                    class="icon-TiktokLogo"></a></li>
                        @endif
                        @if (config('settings.site_linkedin'))
                            <li><a href="{{ config('settings.site_linkedin') }}" target="_blank"
                                    class="icon-LinkedinLogo"></a></li>
                        @endif

                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
