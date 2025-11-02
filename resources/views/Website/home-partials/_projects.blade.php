<div class="section-location-3 sw-layout">
    <div class="tf-container w-1830">
        <div class="heading-section justify-content-center text-center mb_46">
            <span
                class="sub text-uppercase fw-6 text_secondary-color-2 split-text effect-rotate">{{ $projects_section->subtitle }}</span>
            <h3 class="split-text effect-blur-fade">{{ $projects_section->title }}</h3>
        </div>
        <div class="position-relative pb-5">
            <div class="swiper scrolling-effect effectLeft" data-preview="4" data-tablet="2" data-mobile-sm="2"
                data-mobile="1" data-space-lg="30" data-space-md="20" data-space="15">
                <div class="swiper-wrapper ">
                    @foreach ($projects as $project)
                        <div class="swiper-slide">
                            <div class="location-item style-1 hover-image">
                                <a href="{{ route('website.projectDetails', $project) }}" class="img-style">
                                    <img loading="lazy" decoding="async" width="428" height="590"
                                        src="{{ $project->image_path }}" alt="{{ $project->name }}">
                                </a>
                                <div class="content">
                                    <a href="{{ route('website.projectDetails', $project) }}"
                                        class="mb_8 h5 text_primary-color">{{ $project->name }}</a>
                                    <p class="text-caption-1">{{ $project->short_desc }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="sw-dots style-1 sw-pagination-layout text-center mt_24 d-xl-none">
                </div>
            </div>
            <div class="sw-button nav-prev-layout xl-hide">
                <i class="icon-CaretLeft"></i>
            </div>
            <div class="sw-button nav-next-layout xl-hide">
                <i class="icon-CaretRight"></i>
            </div>
        </div>
        <a href="{{ route('website.projects') }}" class="tf-btn btn-bg-1 mx-auto btn-px-32 scrolling-effect effectBottom"
            style="--button-width: 208.594px; translate: none; rotate: none; scale: none; transform: translate(0px, 0%); opacity: 1;">
            <span>{{ __('website.view_all_projects') }}</span>
            <span class="bg-effect" style="top: 327.641px; left: 202.297px;"></span>
        </a>
    </div>
</div>
