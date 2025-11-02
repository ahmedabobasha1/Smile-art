<x-website.layout>
    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => 'شركاء النجاح'])
    <!-- end banner -->
    <section class="partners py-5 bg-light">
        <div class="container text-center">
          <div class="row g-4">
            @foreach ($partners as $partner )
            
            <div class="col-lg-4 wow fadeInUp" data-wow-delay="0.2s">
              <img
                src="{{ $partner->logo_path }}"
                alt="{{ $partner->name }}"
                class="w-100 object-fit-contain"
                style="height: 200px"
              />
              <h1>{{ $partner->name }}</h1>
            </div>
            @endforeach
          </div>
        </div>
      </section>
</x-website.layout>