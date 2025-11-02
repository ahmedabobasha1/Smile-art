<div class="section-call-back tf-spacing-6">
  <div class="tf-container">
      <div class="row align-items-center">
          <div class="col-lg-6">
              <div class="left">
                  <div class="heading-section mb_40">
                     
                      <h3 class="split-text effect-blur-fade">{{ __('website.contact_with_us') }}</h3>
                   
                  </div>
                  <div class="info tf-grid-layout md-col-1">
                      <div class="item effect-icon scrolling-effect effectBottom">
                          <div class="icon">
                              <i class="icon-PhoneCall"></i>
                          </div>
                          <div>
                              <div class="text-title fw-6 text_primary-color mb_4">{{ __('website.contact_us') }}</div>
                              <p>{{ $phone }}</p>
                          </div>
                      </div>
                      <div class="item effect-icon  scrolling-effect effectBottom" data-delay="0.2">
                          <div class="icon">
                              <i class="icon-EnvelopeSimple"></i>
                          </div>
                          <div>
                              <div class="text-title fw-6 text_primary-color mb_4">{{ __('website.email') }}:</div>
                              <a href="mailto:{{config('settings.site_email')}}"
                                  class="link text_secondary-color text-body-default">{{ config('settings.site_email')}}</a>
                          </div>
                      </div>
                      <div class="item effect-icon scrolling-effect effectBottom" data-delay="0.2">
                          <div class="icon">
                              <i class="icon-EnvelopeSimple"></i>
                          </div>
                          <div>
                              <div class="text-title fw-6 text_primary-color mb_4">{{ __('website.address') }}:</div>
                              <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($main_address->address) }}" target="_blank"
                                  class="link text_secondary-color text-body-default">{{ $main_address->address}}</a>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <div class="col-lg-6">
             @include('Website.partials._contact-form')
          </div>
      </div>
   
      
  </div>
</div>