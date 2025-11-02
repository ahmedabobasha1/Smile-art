<x-website.layout :seoHandler="$seoHandler ?? ''">

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => __('website.about_us') ])
    <!-- end banner -->
    <!-- start about section -->
    @include('Website.about-partials._about', ['about' => $about])
    <!-- end about section -->
  
</x-website.layout>