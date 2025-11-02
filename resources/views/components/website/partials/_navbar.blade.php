<header class="header style-1 header-sticky">
    <div class="tf-container w-lg">
        <div class="header-inner">
            <div class="mobile-button d-xl-none" data-bs-toggle="offcanvas" data-bs-target="#menu-mobile"
                aria-controls="menu-mobile">
                <div class="burger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
            <nav class="main-menu">
                <ul class="navigation ">
                    @foreach ($menus as $menu)
                        @if ($menu->segment == '/projects')
                            <li class="has-child text-menu"><a
                                    href="{{ LaravelLocalization::localizeUrl($menu->segment) }}"
                                    class="link-no-action toggle splitting">
                                    <span class="text" data-splitting>{{ $menu->name }}</span>
                                    <span class="text" data-splitting>{{ $menu->name }}</span>
                                </a>
                                <ul class="submenu">
                                    @foreach ($headerProjects as $project)
                                        <li><a
                                                href="{{ route('website.projectDetails', $project) }}">{{ $project->name }}</a>
                                        </li>
                                    @endforeach
                                </ul>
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
            </nav>
            <div class="header-right d-flex align-items-center gap_20">

                @foreach (LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    @if($localeCode != app()->getLocale())
                    <a href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}"
                        class="link text-button text_white" hreflang="{{ $localeCode }}"
                        data-lantext="{{ $properties['native'] }}">{{ $properties['native'] }}
                    </a>
                    @endif
                @endforeach

            </div>
        </div>
    </div>
</header>