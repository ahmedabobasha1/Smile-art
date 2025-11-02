<x-website.layout :seoHandler="$seoHandler ?? ''">
    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => __('website.contact_us')])
    <!-- end banner -->


    <!-- Start Contact Area -->
    <div class="tf-container section-contact tf-spacing-1">
        <!-- map -->
        <div class="map-box">
          <iframe
            src="{{ config('settings.site_map') }}"
            width="100%"
            height="450"
            style="border: 0"
            allowfullscreen=""
            loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
          ></iframe>
        </div>
        <!-- End map -->

        <!-- form-contact -->
        <div class="row pb-0">
          <div class="col-md-6">
            <div class="box-contact">
              <div class="heading mb_23">
                <h4 class="mb_8">{{ __('website.reach_out_to_us') }}</h4>
              
              </div>
              <ul class="info d-grid gap_20 mb_36">
                <li>
                  <i class="icon icon-MapPin"></i>
                  <div class="content">
                    <div class="text-title fw-6 text_primary-color mb_4">
                      {{ __('website.our_address') }}:
                    </div>
                    <p>{{ $main_address->address }}</p>
                  </div>
                </li>
                <li>
                  <i class="icon icon-PhoneCall"></i>
                  <div class="content">
                    <div class="text-title fw-6 text_primary-color mb_4">
                      {{ __('website.contact_us') }}:
                    </div>
                    <p>{{ $phone }}</p>
                  </div>
                </li>
                <li>
                  <i class="icon icon-Alarm"></i>
                  <div class="content">
                    <div class="text-title fw-6 text_primary-color mb_4">
                      {{ __('website.email_address') }}:
                    </div>
                    <a
                      href="#"
                      class="link text_secondary-color text-body-default"
                      >{{ config('settings.site_email') }}</a
                    >
                  </div>
                </li>
              </ul>
              <div class="">
                <h5 class="mb_12">{{ __('website.follow_us') }}:</h5>
                <ul class="tf-social d-flex gap_24">
                    @if(config('settings.site_facebook'))
                  <li><a href="{{config('settings.site_facebook')}}" target="_blank" class="icon-FacebookLogo"></a></li>
                  @endif
                  @if(config('settings.site_twitter'))
                  <li><a href="{{config('settings.site_twitter')}}" target="_blank" class="icon-XLogo"></a></li>
                  @endif
                  @if(config('settings.site_tiktok'))
                  <li><a href="{{config('settings.site_tiktok')}}" target="_blank" class="icon-TiktokLogo"></a></li>
                  @endif
                  @if(config('settings.site_instagram'))
                  <li><a href="{{config('settings.site_instagram')}}" target="_blank" class="icon-InstagramLogo"></a></li>
                  @endif
                  @if(config('settings.site_youtube'))
                  <li><a href="{{config('settings.site_youtube')}}" target="_blank" class="icon-YoutubeLogo"></a></li>
                  @endif
                </ul>
              </div>
            </div>
          </div>
          <div class="col-md-6">
          @include('Website.partials._contact-form')
          </div>
        </div>
        <!-- End form-contact -->
      </div>
    <!-- End Contact Area -->
</x-website.layout>
