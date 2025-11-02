<x-website.layout :seoHandler="$seoHandler ?? ''">
    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => $blog->name])
    <!-- end banner -->

    <!-- start blog details -->
    <section class="blog blog-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 col-md-12 blog-pots">
                    <div class="row">
                        <div class="col-md-12 col-xs-12">
                            <div class="news-item details no-mb2">
                                <div class="news-item-img">
                                    <img class="img-responsive" src="{{ $blog->image_path }}"
                                        alt="{{ $blog->alt_image }}">
                                </div>
                                <div class="news-item-text details pb-0">
                                    <a href="{{ route('website.blogDetails', $blog) }}">
                                        <h3>{{ $blog->name }}</h3>
                                    </a>

                                    <div class="news-item-descr big-news details visib mb-0">
                                        <p class="mb-3">{!! $blog->long_desc !!}</p>

                                    </div>
                                </div>
                            </div>
                            <div class="contact-us p-0">
                                <form class="contact-form" name="contactform" method="post"
                                    action="{{ route('website.saveConatct') }}">
                                    @csrf


                                    <div class="form-group">
                                        <input type="text" required class="form-control input-custom input-full"
                                            name="name" placeholder="{{ __('website.name') }}">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" required class="form-control input-custom input-full"
                                            name="phone" placeholder="{{ __('website.phone') }}">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" class="form-control input-custom input-full"
                                            name="email" placeholder="{{ __('website.email') }}">
                                    </div>
                                    <div class="form-group">
                                        <textarea class="form-control textarea-custom input-full" id="ccomment" name="message" required rows="8"
                                            placeholder="Message">{{ old('message') }}</textarea>
                                    </div>
                                    <button type="submit" id="submit-contact"
                                        class="btn btn-primary btn-lg">{{ __('website.submit') }}</button>
                                </form>
                            </div>

                        </div>
                    </div>


                </div>
                <aside class="col-lg-12 col-md-12">
                    <div class="widget">
                        <div class="recent-post pt-5">
                            <h5 class="font-weight-bold mb-4">{{ __('website.recent_posts') }}</h5>
                            <div class="news-wrap">
                                <div class="row">
                                    <div class="col-xl-6 col-md-12 col-xs-12" data-aos="fade-right">
                                        @foreach ($related_blogs as $related_blog)
                                            <div class="news-item news-item-sm">
                                                <a href="{{ route('website.blogDetails', $related_blog) }}"
                                                    class="news-img-link">
                                                    <div class="news-item-img">
                                                        <img class="resp-img" src="{{ $related_blog->image_path }}"
                                                            alt="{{ $related_blog->alt_image }}">
                                                    </div>
                                                </a>
                                                <div class="news-item-text">
                                                    <a href="{{ route('website.blogDetails', $related_blog) }}">
                                                        <h3>{{ $related_blog->name }}</h3>
                                                    </a>
                                                    <span class="date">{{ $related_blog->date }}</span>
                                                    <div class="news-item-descr">
                                                        <p>{{ $related_blog->short_desc }}</p>
                                                    </div>
                                                    <div class="news-item-bottom">
                                                        <a href="{{ route('website.blogDetails', $related_blog) }}"
                                                            class="news-link">{{ __('website.read_more') }} <i
                                                                class="fa fa-long-arrow-right ml-2"></i></a>

                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                </div>
                            </div>
                        </div>

                    </div>
                </aside>
            </div>
        </div>
    </section>
    <!-- end blog details -->
</x-website.layout>
