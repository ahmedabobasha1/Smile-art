<footer class="first-footer rec-pro">
  <div class="top-footer bg-black-2">
      <div class="container-fluid">
          <div class="row">
              <div class="col-lg-3 col-md-6">
                  <div class="netabout">
                      <a href="{{ route('website.home') }}" class="logo">
                          <img src="{{ Path::AppLogo() }}" alt="{{ config('configrations.site_name') }}">
                      </a>
                      <p>{!! config('configrations.site_footer_text') !!}</p>
                  </div>
                  
              </div>
              <div class="col-lg-2 col-md-6">
                  <div class="navigation">
                      <h3>{{ __('website.navigation') }}</h3>
                      <div class="nav-footer">
                          <ul>
                              <li><a href="{{ route('website.home') }}">{{ __('website.home') }}</a></li>
                              <li><a href="{{ route('website.about-us') }}">{{ __('website.about_us') }}</a></li>
                              <li><a href="{{ route('website.projects') }}">{{ __('website.our_projects') }}</a></li>
                              <li><a href="{{ route('website.blogs') }}">{{ __('website.our_blogs') }}</a></li>
                              <li class="no-mgb"><a href="{{ route('website.contact-us') }}">{{ __('website.contact_us') }}</a></li>
                          </ul>
                      </div>
                  </div>
              </div>
              <div class="col-lg-4 col-md-6">
                  <div class="widget">
                      <h3>{{ __('website.contact_with_us') }}</h3>
                      <div class="contactus">
                      <ul>
                          <li>
                              <div class="info">
                                  <i class="fa fa-map-marker" aria-hidden="true"></i>
                                  <p class="in-p">{{ $main_address->address }}</p>
                              </div>
                          </li>
                          <li>
                              <div class="info">
                                  <i class="fa fa-phone" aria-hidden="true"></i>
                                  <a href="tel:{{ $fullPhone }}"><p class="in-p">{{ $phone }}</p></a>
                              </div>
                          </li>
                          <li>
                              <div class="info">
                                  <i class="fa fa-envelope" aria-hidden="true"></i>
                                  <a href="mailto:{{ config('settings.site_email') }}"><p class="in-p ti">{{ config('settings.site_email') }}</p></a>
                              </div>
                          </li>
                      </ul>
                      <ul class="netsocials mt-5">
                        @if(config('settings.site_facebook'))   
                          <li><a href="{{ config('settings.site_facebook') }}" target="_blank"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                          @endif
                          @if(config('settings.site_twitter'))
                          <li><a href="{{ config('settings.site_twitter') }}" target="_blank"><i class="fab fa-twitter" aria-hidden="true"></i></a></li>
                          @endif
                          @if(config('settings.site_instagram'))
                          <li><a href="{{ config('settings.site_instagram') }}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                          @endif
                          @if(config('settings.site_youtube'))
                          <li><a href="{{ config('settings.site_youtube') }}" target="_blank"><i class="fab fa-youtube" aria-hidden="true"></i></a></li>
                          @endif
                        
                      </ul>
                  </div>
                  </div>
              </div>
              <div class="col-lg-3 col-md-6">
                  <div class="newsletters">
                      <h3>{{ $newsletters_section->title }}</h3>
                      <p>{{ $newsletters_section->short_desc }}</p>
                  </div>
                  <form class="bloq-email  form-inline" method="post" action="{{ route('website.subscribe') }}">
                    @csrf
                      <label for="subscribeEmail" class="error"></label>
                      <div class="email">
                          <input type="email" id="subscribeEmail" name="email" placeholder="{{ __('website.enter_your_email') }}">
                          <input type="submit" value="{{ __('website.subscribe') }}">
                          <p class="subscription-success"></p>
                      </div>
                  </form>
              </div>
          </div>
      </div>
  </div>
  <div class="second-footer rec-pro">
      <div class="container-fluid sd-f">
          <p>© All Rights Reserved Inscription, Developed and Designed by <a href="https://www.be-group.com/en">BeGroup</a> | 2025</p>
      </div>
  </div>
</footer>