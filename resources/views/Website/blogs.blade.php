<x-website.layout :seoHandler="$seoHandler ?? ''">

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => __('website.our_blogs')])
    <!-- end banner -->
    <section class="blog-section bg-black-1 rec-pro">
      <div class="container-fluid">
          <div class="news-wrap">
              <div class="row">
                  <div class="col-xl-6 col-md-12 col-xs-12" data-aos="fade-right">
                    @foreach ($blogs as $blog)
                      <div class="news-item news-item-sm">
                          <a href="{{ route('website.blogDetails', $blog) }}" class="news-img-link">
                              <div class="news-item-img">
                                  <img class="resp-img" src="{{ $blog->image_path }}" alt="{{ $blog->alt_image }}">
                              </div>
                          </a>
                          <div class="news-item-text">
                              <a href="{{ route('website.blogDetails', $blog) }}"><h3>{{ $blog->name }}</h3></a>
                              <span class="date">{{ $blog->date }}</span>
                              <div class="news-item-descr">
                                  <p>{{ $blog->short_desc }}</p>
                              </div>
                              <div class="news-item-bottom">
                                  <a href="{{ route('website.blogDetails', $blog) }}" class="news-link">{{ __('website.read_more') }} <i class="fa fa-long-arrow-right ml-2"></i></a>
                                  
                              </div>
                          </div>
                      </div>
                      @endforeach
                  </div>
                 
              </div>
          </div>
      </div>
  </section>
</x-website.layout>
