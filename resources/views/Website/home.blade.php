<x-website.layout :seoHandler="$seoHandler ?? ''">

    {{-- @if ($sliders->isNotEmpty()) --}}
    @include('Website.home-partials._slider')
    {{-- @endif --}}

    @if (isset($about))
        @include('Website.home-partials._about')
    @endif


    @if (isset($projects) && $projects->isNotEmpty())
        @include('Website.home-partials._projects')
    @endif

    @include('Website.home-partials._contact-us')

    @include('Website.home-partials._banner')


    @if ($partners->isNotEmpty())
        @include('Website.home-partials._partners')
    @endif



</x-website.layout>
