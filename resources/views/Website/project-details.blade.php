<x-website.layout>
    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => $project->name])
    <!-- end banner -->
    <div class="main-content section-onepage">
        <div class="properties-details tf-spacing-1 pt-0">
            <div class="tf-container">
                <div class="row">
                    <div class="col-lg-8">
                        <div id="overview" class="section tf-spacing-9 properties-hero">
                            <div class="right">
                                <div class="wrap-thumb">
                                    <div class="swiper sw-single">
                                        <div class="swiper-wrapper">
                                            @foreach ($project->images as $image)
                                                <div class="swiper-slide">
                                                    <div class="thumb-main">
                                                        <a href="{{ $image->image_path('projects/', $project->id) }}" data-fancybox="gallery"
                                                            class="img-style">
                                                            <img width="1200" height="675" loading="eager"
                                                                decoding="async" src="{{ $image->image_path('projects/', $project->id) }}"
                                                                alt="{{ $project->alt_image }}" />
                                                        </a>
                                                    </div>
                                                </div>
                                            @endforeach


                                        </div>
                                    </div>
                                </div>
                                <div class="sw-button sw-thumbs-prev">
                                    <i class="icon-CaretLeft"></i>
                                </div>
                                <div class="sw-button sw-thumbs-next">
                                    <i class="icon-CaretRight"></i>
                                </div>
                                <div class="wrap-pagi">
                                    <div class="swiper thumbs-sw-pagi" data-preview="6" data-mobile="3" data-space="12">
                                        <div class="swiper-wrapper">
                                            @foreach ($project->images as $image)
                                                <div class="swiper-slide">
                                                    <div class="image-detail">
                                                        <img loading="lazy" decoding="async"
                                                            src="{{ $image->image_path('projects/', $project->id) }}" width="100"
                                                            height="100" alt="{{ $project->alt_image }}" />
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="tf-spacing-9">
                                <div class="properties-description properties-2">
                                    <h5 class="properties-title mb_20">Description</h5>
                                    <p class="mb_8 text-body-2">
                                        {!! $project->long_desc !!}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 tf-spacing-9">
                        <div class="wrap-sidebar-right">
                            <div class="tf-filter-sidebar style-2 ms-lg-auto">
                                <form class="form-call-back scrolling-effect effectRight" action="{{ route('website.saveConatct') }}" method="post">
                                    @csrf
                                    <div class="tf-grid-layout row gap_20 mb_20">
                                        <fieldset class="">
                                            <label for="fullName" class="text-button text_primary-color fw-7 mb_8">
                                                {{ __('website.name') }}</label>
                                            <input class="" id="fullName" type="text" placeholder="{{ __('website.name') }}"
                                                name="name" tabindex="2" value="{{ old('name') }}" aria-required="true"
                                                required="" />
                                        </fieldset>
                                        <fieldset class="">
                                            <label for="email"
                                                class="text-button text_primary-color fw-7 mb_8">{{ __('website.email') }}</label>
                                            <input class="" id="email" type="email"
                                                placeholder="{{ __('website.email') }}" name="email" tabindex="2"
                                                value="{{ old('email') }}" aria-required="true" required="" />
                                        </fieldset>
                                    </div>
                                    <div class="tf-grid-layout gap_20 mb_24">
                                        <fieldset class="">
                                            <label for="phone"
                                                class="text-button text_primary-color fw-7 mb_8">{{ __('website.phone') }}</label>
                                            <input class="" id="phone" type="number"
                                                placeholder="{{ __('website.phone') }}" name="phone" tabindex="2"
                                                value="{{ old('phone') }}" aria-required="true" required="" />
                                        </fieldset>
                                        <fieldset class="">
                                            <label for="message"
                                                class="text-button text_primary-color fw-7 mb_8">{{ __('website.message') }}</label>
                                            <textarea class="" id="message" type="text"
                                                placeholder="{{ __('website.message') }}" name="message" tabindex="2"
                                                value="{{ old('message') }}" aria-required="true" required=""></textarea>
                                        </fieldset>
                                       
                                    </div>
                                    <button class="tf-btn btn-bg-1 btn-px-28 w-full" type="submit">
                                        <span>{{ __('website.submit') }}</span>
                                        <span class="bg-effect"></span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="tf-container sw-layout tf-spacing-1 pt-0">
            <div class="heading-section mb_48">
                <h3>{{ __('website.recent_projects') }}</h3>
            </div>
            <div class="swiper" data-preview="3" data-tablet="2" data-mobile-sm="2" data-mobile="1"
                data-space-lg="30" data-space-md="20" data-space="15">
                <div class="swiper-wrapper">
                    @foreach ($recent_projects as $project)
                    <div class="swiper-slide">
                        <div class="location-item style-1 hover-image">
                            <a href="{{ route('website.projectDetails', $project) }}" class="img-style">
                                <img loading="lazy" decoding="async" width="428" height="590"
                                    src="{{ $project->image_path }}" alt="{{ $project->alt_image }}" />
                            </a>
                            <div class="content">
                                <a href="{{ route('website.projectDetails', $project) }}" class="mb_8 h5 text_primary-color">{{ $project->name }}</a>
                                <p class="text-caption-1">{{ $project->short_desc }}</p>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="sw-dots style-1 sw-pagination-layout text-center mt_24"></div>
            </div>
        </div>
    </div>
</x-website.layout>
