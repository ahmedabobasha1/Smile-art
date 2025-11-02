<x-website.layout :seoHandler="$seoHandler ?? ''">

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => __('website.doctors')])
    <!-- end banner -->

    <!-- start Doctors Section -->
    @if ($doctors->isNotEmpty())
        <!--==========================Doctors==========================-->
        <section id="doctors" class="py-5 doctors">
            <div class="container py-5">
          
          
              <div class="row g-5">
                <!-- Doctor 1 -->

                @foreach ($doctors as $doctor)
                <div class="col-md-6 col-lg-3">
                  <div
                    class="card doctor-card text-center border-0 shadow-sm  rounded-5 wow fadeInUp"
                    data-wow-delay="0.2s"
                  >
                  <a href="{{ route('website.teamDetails', $doctor) }}">
                    <img
                    src="{{ $doctor->image_path }}"
                     class="card-img-top rounded-5 mx-auto  w-100 "
                   alt="{{ $doctor->alt_image }}"
                   style=" height: 250px; object-fit: cover"
                   />
                   <div class="card-body px-3 py-4">
                     <h5 class="card-title main-color fw-bold">{{ $doctor->name }}</h5>
                     <p class="text-second mb-1">{{ $doctor->job_title }}</p>
                     <p class="text-muted fs-6">{{ $doctor->bio }}</p>
                   </div>
                  </a>
              
                  </div>
                </div>
                @endforeach
          
             
              </div>
          
              <!-- Button -->
              
            </div>
          </section>
        <!--==========================Doctors==========================-->
    @endif

    <!-- end Doctors Section-->


</x-website.layout>
