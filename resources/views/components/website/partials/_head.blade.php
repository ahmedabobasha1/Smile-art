{{-- SEO Meta --}}
@seo($seoHandler)
    {!! $seoHandler->renderMetaTags() !!}
    {!! $seoHandler->renderSchema() !!}
@endseo


<link rel="shortcut icon" type="image/x-icon" href="{{ Path::FavIcon() }}">


<!-- Links of CSS files -->

<!-- Mobile Specific Metas -->
<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">

<!-- Theme Style -->
<link rel="stylesheet" type="text/css" href="{{ Path::css('bootstrap.css') }}">
<link rel="stylesheet" type="text/css" href="{{ Path::css('animate.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ Path::css('jquery.fancybox.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ Path::css('odometer.min.css') }}">

<link rel="stylesheet" type="text/css" href="{{ Path::css('swiper-bundle.min.css') }}">
<link rel="stylesheet" type="text/css" href="{{ Path::css('styles.css') }}">

<!-- Font -->
<link rel="stylesheet" href="{{ asset('assets/website/font/fonts.css') }}">

<!-- Icon -->
<link rel="stylesheet" type="text/css" href="{{ asset('assets/website/icons/icomoon/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />


<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet">


<!-- Toastr -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
