<div class="offcanvas offcanvas-end mobile-nav-wrap " tabindex="-1" id="menu-mobile" aria-labelledby="menu-mobile">
    <div class="fixed-nav-rounded-div">
        <div class="rounded-div-wrap">
            <div class="rounded-div"></div>
        </div>
    </div>
    <div class="offcanvas-header top-nav-mobile">
        <div class="offcanvas-title">
            <a href="{{ route('website.home') }}" class="site-logo">
                <img src="{{ Path::AppLogo() }}" alt="{{ config('configrations.site_name') }}" class="main-logo" width="193" height="44"
                    data-light="{{ Path::AppLogo() }}" data-dark="{{ Path::AppLogo() }}">
            </a>
        </div>
        <div data-bs-dismiss="offcanvas" class="btn-close-menu">
            <i class="icon-times-solid"></i>
        </div>
    </div>
    <div class="offcanvas-body inner-mobile-nav">
        <div class="mb-body">
            <ul id="menu-mobile-menu" class="style-1">

                @foreach ($menus as $menu)
                @if ($menu->segment == '/projects')
                <li class="menu-item menu-item-has-children-mobile">
                    <a href="#dropdown-menu-three" class="item-menu-mobile collapsed" data-bs-toggle="collapse"
                        aria-expanded="true" aria-controls="dropdown-menu-three">
                        {{ $menu->name }}
                    </a>
                    <div id="dropdown-menu-three" class="collapse" data-bs-parent="#menu-mobile-menu">
                        <ul class="sub-mobile">
                            @foreach ($headerProjects as $project)
                            <li class="menu-item"><a href="{{ route('website.projectDetails', $project) }}">{{ $project->name }}</a></li>
                            @endforeach 
                        </ul>
                    </div>
                </li>
                @else
                    <li class="text-menu"><a href="{{ LaravelLocalization::localizeUrl($menu->segment) }}"
                            class=" toggle splitting">
                            <span class="text" data-splitting>{{ $menu->name }}</span>
                            <span class="text" data-splitting>{{ $menu->name }}</span>
                        </a></li>
                @endif
            @endforeach
                
            </ul>
            <div class="support">
             
                <a href="#" class="text-need"> {{__('website.need')}}</a>
                <ul class="mb-info">
                    <li>{{__('website.call_us')}} <span class="number">{{ $phone}}</span></li>
                    <li>{{__('website.email')}} <a href="mailto:{{ config('settings.site_email') }}" class="link">{{ config('settings.site_email') }}</a></li>
                    <li>
                        <div class="wrap-social">
                            <p>{{__('website.follow_us')}}:</p>
                            <ul class="social align-items-center d-flex gap_24">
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
                                @if(config('settings.site_linkedin'))
                                <li><a href="{{ config('settings.site_linkedin') }}" target="_blank" class="icon-LinkedinLogo"></a></li>
                                @endif
                            </ul>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>