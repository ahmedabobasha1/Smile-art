<div class="section-process tf-spacing-1">
    <div class="tf-container">
        <div class="row tabs-hover-wrap align-items-center">
            <div class="col-lg-5">
                <div class="heading-section mb_20">
                    <span
                        class="sub text-uppercase fw-6 text_secondary-color-2 split-text effect-rotate">{{ $about->title }}</span>
                    <h3 class="split-text effect-blur-fade">{{ $about->subtitle }}</h3>
                </div>
                <p class="text-body-2 split-text split-lines-transform pb-5">{{ $about->short_desc }}</p>
                <a href="{{ route('website.about-us') }}" class="tf-btn btn-bg-1 btn-px-32">
                    <span>{{ __('website.view_properties') }}</span>
                    <span class="bg-effect"></span>
                </a>
            </div>
            <div class="col-lg-7">
                <div class="tab-content-wrap">
                    <div id="tab1" class="tab-content">
                        <div class="img-style">
                            <img loading="lazy" decoding="async" src="{{ $about->image_path }}"
                                width="690" height="518" alt="{{ $about->title }}">
                        </div>
                    </div>
                  
                </div>
            </div>
        </div>
    
        
    </div>
</div>