<x-website.layout :seoHandler="$seoHandler ?? ''">

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => $service->name])
    <!-- end banner -->
    <!-- start service details -->
    <section class="blog blog-section">
      <div class="container">
          <div class="row">
              <div class="col-lg-8 col-md-12 blog-pots">
                  <div class="row">
                      <div class="col-md-12 col-xs-12">
                          <div class="news-item details no-mb2">
                                  <div class="news-item-img">
                                      <img class="img-responsive" src="{{ $service->image_path }}" alt="{{ $service->alt_image }}">
                                  </div>
                              <div class="news-item-text details pb-0">
                                  <a href="{{ route('website.serviceDetails', $service) }}"><h3>{{ $service->name }}</h3></a>
                                 
                                  <div class="news-item-descr big-news details visib mb-0">
                                      <p class="mb-3">{{ $service->long_desc }}</p>

                                  </div>
                              </div>
                          </div>
                              <div class="contact-us p-0">
                                  <form class="contact-form" name="contactform" method="post" action="{{ route('website.saveConatct')}}">
                                    @csrf
                                 
                                 
                                  <div class="form-group">
                                      <input type="text" required class="form-control input-custom input-full" name="name" placeholder="{{ __('website.name') }}">
                                  </div>
                                  <div class="form-group">
                                      <input type="number" required class="form-control input-custom input-full" name="phone" placeholder="{{ __('website.phone') }}">
                                  </div>
                                  <div class="form-group">
                                      <input type="email" class="form-control input-custom input-full" name="email" placeholder="{{ __('website.email') }}">
                                  </div>
                                  <div class="form-group">
                                      <textarea class="form-control textarea-custom input-full" id="ccomment" name="message" required rows="8" placeholder="{{ __('website.message') }}"></textarea>
                                  </div>
                                  <button type="submit" id="submit-contact" class="btn btn-primary btn-lg">{{ __('website.submit') }}</button>
                              </form>
                              </div>
                              
                      </div>
                  </div>
                 
          
              </div>
              <aside class="col-lg-4 col-md-12">
                  <div class="widget">
                      
                      <div class="recent-post">
                          <h5 class="font-weight-bold">{{ __('website.more_services') }}</h5>
                          <ul>
                              @foreach ($related_services as $related_service)
                              <li><a href="{{ route('website.serviceDetails', $related_service) }}"><i class="fa fa-caret-right" aria-hidden="true"></i>{{ $related_service->name }}</a></li>
                              @endforeach
                          </ul>
                      </div>
                      <div class="recent-post">
                          <div class="bgc">
                              <div class="call-info">
                                  <h3>{{ __('website.contact_details') }}</h3>
                                  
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
                              </div>
                          </div>
                      </div>
                     
                  </div>
              </aside>
          </div>
      </div>
  </section>
    <!-- end service details -->
</x-website.layout>
