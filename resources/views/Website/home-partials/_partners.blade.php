<div class="section-testimonials tf-spacing-1">
  <div class="heading-section justify-content-center text-center mb_40    ">
      <h3>{{ __('website.our_partners') }}</h3>
  </div>
  <div class="tf-container sw-layout">
    
      <div class="wrap-infiniteslide">
          <div class="infiniteslide " data-clone="2" data-style="left">
              @foreach ($partners as $partner)
                <div class="marquee-item ">
                    <div class="brand">
                        <img src="{{ $partner->logo_path }}" alt="{{ $partner->alt_logo }}">
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>