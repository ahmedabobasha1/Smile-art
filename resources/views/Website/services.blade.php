<x-website.layout :seoHandler="$seoHandler ?? ''">

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => __('website.services')])
    <!-- end banner -->

    <!-- start Services Section -->
    @if ($services->isNotEmpty())
        <!--==========================Services==========================-->
        <section class="services-home rec-pro">
            <div class="container-fluid">

                <div class="row">
                    @foreach ($services as $service)
                        <div class="col-lg-3 col-md-12 m-top-0 m-bottom-40" data-aos="fade-up" data-aos-delay="150">
                            <div class="service bg-light-2 border-1 border-light box-shadow-1 box-shadow-2-hover">
                                <div class="media">
                                    <img src="{{ $service->icon_path }}" alt="{{ $service->alt_icon }}" class="img-fluid">
                                </div>
                                <div class="agent-section p-top-35 p-bottom-30 p-right-25 p-left-25">
                                    <h4 class="m-bottom-15 text-bold-700">{{ $service->name }}</h4>
                                    <p>{{ $service->short_desc }}</p>
                                    <a class="text-base text-base-dark-hover text-size-13"
                                        href="{{ route('website.serviceDetails', $service) }}">{{ __('website.read_more') }}
                                        <i class="fa fa-long-arrow-right ml-2"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
        <!--==========================Services==========================-->
    @endif

    <!-- end Services Section-->


</x-website.layout>
