<x-website.layout :seoHandler="$seoHandler ?? ''">

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => __('website.gallery')])
    <!-- end banner -->
    <div class="gallery py-5">
        <div class="container">
            <div class="row">
                @foreach ($albums as $album)
                    <div class="col-md-4">
                        <div class="thumb-main">
                            <a href="{{ $album->image_path }}" data-fancybox="gallery" class="img-style">
                                <img width="930" height="620" loading="eager" decoding="async" src="{{ $album->image_path }}" alt="{{ $album->alt_image }}">
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-website.layout>