<x-website.layout :seoHandler="$seoHandler ?? ''">

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => $team->name])
    <!-- end banner -->
    <!-- start service details -->
   
    <section id="doctor" class="py-5 doctor ">
        <div class="container py-5">
          <div class="row  g-4">
            
            <!-- صورة الطبيب -->
            <div class="col-lg-4">
              <div class="card border-0 shadow-main rounded-5 overflow-hidden">
                <img
                  src="{{ $team->image_path }}"
                  alt="{{ $team->alt_image }}"
                  class="w-100"
                  style="height: 500px; object-fit:contain"
                />
              </div>
            </div>
      
            <!-- معلومات الطبيب -->
            <div class="col-lg-8">
              <div class="doctor-info bg-white shadow-main p-4 rounded-5 h-100">
                <h2 class="fw-bold mb-4 main-color">{{ $team->name }}</h2>
                <p class="text-muted fs-6">{!! $team->text !!}</p>
              </div>
            </div>
      
            
          </div>
        </div>
      </section>
    <!-- end service details -->
</x-website.layout>
