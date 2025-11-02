

<div class="page-title style-default">
    <div class="thumbs">
      <img
        src="{{ $banner->image_path }}"
        width="1920"
        height="300"
        alt=""
      />
    </div>
    <div class="content text-center">
      <div class="tf-container">
        <h2 class="title text_white mb_12">{{ $page_title ?? __('website.home') }}</h2>
        <ul class="breadcrumb justify-content-center text-button fw-4">
          <li><a class="" href="{{ route('website.home') }}">{{ trans('website.home') }}</a></li>
         
          <li>{{ $page_title ?? __('website.home') }}</li>
        </ul>
      </div>
    </div>
  </div>