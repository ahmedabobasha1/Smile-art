<footer class="footer">
    <div class="tf-container ">
        <div class="footer-body">
            <div class="row">
                <div class="col-lg-4 col-md-6">
                    <div class="footer-about footer-item">
                        <a href="{{ route('website.home') }}" class="footer-logo mb_17">
                            <img src="{{ Path::AppLogo() }}" alt="{{ config('configrations.site_name') }}" class="main-logo">
                        </a>
                    
                    </div>
                </div>
                <div class="col-lg-4 col-md-6">
                    <div class="footer-content footer-item d-flex justify-content-between">
                        <div class="footer-col-block company">
                            <div class="footer-heading  footer-heading-mobile text-title fw-6 text_white mb_16">
                               {{__('website.our_proprites')}}
                            </div>
                            <div class="tf-collapse-content">
                                <ul class="footer-menu-list d-grid gap_12">
                                    @foreach($footerProjects as $project)
                                    <li class="text-body-default text_color-1">
                                        <a href="{{ route('website.projectDetails', $project) }}" class="link">{{ $project->name }}</a>
                                    </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                        <div class="footer-col-block quick-link">
                            <div class="footer-heading  footer-heading-mobile text-title fw-6 text_white mb_16">
                                {{__('website.quick_links')}}
                            </div>
                            <div class="tf-collapse-content">
                                <ul class="footer-menu-list d-grid gap_12">
                                    <li class="text-body-default text_color-1">
                                        <a href="{{ route('website.home') }}" class="link">{{__('website.home')}}</a>
                                    </li>
                                    <li class="text-body-default text_color-1">
                                        <a href="{{ route('website.about-us') }}" class="link">{{ __('website.about_us') }}</a>
                                    </li>
                                  
                                    <li class="text-body-default text_color-1">
                                        <a href="{{ route('website.projects') }}" class="link">{{ __('website.our_projects') }}</a>
                                    </li>
                                    
                                      <li class="text-body-default text_color-1">
                                        <a href="{{ route('website.contact-us') }}" class="link">{{ __('website.contact_us') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="footer-newsletter footer-item">
                        <div class="footer-heading text-title fw-6 text_white mb_16">
                            {{ __('website.our_location') }}
                        </div>
                        <div class="mb_16">
                            <p class="text_white"><i class="icon-Bookmark"></i><a href="https://www.google.com/maps?q={{ urlencode($main_address->address) }}" target="_blank">{{ $main_address->address }}</a></p>
                        </div>
                        <div class="text-body-default text_secondary-color mb_16">
                        <span class="text_white ms_4"><i class="icon-PhoneCall"></i>{{ $phone }}</span></div>
                        <div class="text-body-default text_secondary-color">
                            <a href="mailto:{{ config('settings.site_email') }}" class="text_white link ms_4">
                                <i class="icon-EnvelopeSimple"></i>{{ config('settings.site_email') }}</a>
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bottom d-flex align-items-center justify-content-between">
            <p class="text_muted-color">All Rights Reserved Dama , Developed and Designed by 

              <a href="https://begroup.com.eg" class="text_white hover-underline-link">Be Group</a>
            </p>
            <ul class="social d-flex gap_24">
                @if(config('settings.site_facebook'))
                <li><a href="{{ config('settings.site_facebook') }}" target="_blank" class="icon-FacebookLogo"></a></li>
                @endif
                @if(config('settings.site_twitter'))
                <li><a href="{{ config('settings.site_twitter') }}" target="_blank" class="icon-XLogo"></a></li>
                @endif
                @if(config('settings.site_instagram'))
                <li><a href="{{ config('settings.site_instagram') }}" target="_blank" class="icon-InstagramLogo"></a></li>
                @endif
                @if(config('settings.site_youtube'))
                <li><a href="{{ config('settings.site_youtube') }}" target="_blank" class="icon-YoutubeLogo"></a></li>
                @endif
                @if(config('settings.site_tiktok'))
                <li><a href="{{ config('settings.site_tiktok') }}" target="_blank" class="icon-TiktokLogo"></a></li>
                @endif
               
            </ul>
        </div>
    </div>
</footer>