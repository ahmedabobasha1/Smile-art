<x-website.layout>

    <!-- start banner -->
    @include('Website.partials._banner', ['page_title' => __('website.projects')])
    <!-- end banner -->
    @if ($projects->isNotEmpty())
    <div class="section-properties">
        <div class="tf-spacing-1">
          <div class="tf-container">
            <div class="flat-animate-tab">
              <div class="tab-content">
                <div
                  class="tab-pane active show"
                  id="gridLayout"
                  role="tabpanel"
                >
                  <div class="tf-grid-layout lg-col-3 md-col-2">
                    @foreach ($projects as $project)
                    <div class="location-item style-1 hover-image">
                      <a href="{{ route('website.projectDetails', $project) }}" class="img-style">
                        <img
                          loading="lazy"
                          decoding="async"
                          width="428"
                          height="590"
                          src="{{ $project->image_path }}"
                          alt="{{ $project->alt_image }}"
                        />
                      </a>
                      <div class="content">
                        <a href="{{ route('website.projectDetails', $project) }}" class="mb_8 h5 text_primary-color"
                          >{{ $project->name }}</a
                        >
                        <p class="text-caption-1">{{ $project->short_desc }}</p>
                      </div>
                    </div>
                    @endforeach
                 
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    @endif
</x-website.layout>
