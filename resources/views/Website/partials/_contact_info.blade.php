<div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
    <div class="row g-4">
        <!-- Let's Talk -->
        <div class="col-12">
            <div class="p-4 bg-white rounded-5 shadow">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-circle main-color fs-4">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h5 class="fw-bold second-color mb-0">{{ __('website.contact_us') }}</h5>
                </div>
                <ul class="list-unstyled mb-0 ps-5 d-grid gap-2 h-100">
                    <li>
                        <strong>{{ __('website.phone') }}:</strong>
                        <a href="tel:{{ $fullPhone }}"
                            class="second-color text-decoration-none">{{ $phone }}</a>
                    </li>
                    <li>
                        <strong>{{ __('website.whatsapp') }}:</strong>
                        <a href="https://wa.me/{{ config('settings.site_whatsapp') }}" target="_blank"
                            class="second-color text-decoration-none"
                            dir="ltr">{{ config('settings.site_whatsapp') }}</a>
                    </li>
                    <li>
                        <strong>{{ __('website.email') }}:</strong>
                        <a href="mailto:{{ config('settings.site_email') }}"
                            class="second-color text-decoration-none">{{ config('settings.site_email') }}</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Our Timing -->
        <div class="col-12">
            <div class="p-4 bg-white rounded-5 shadow">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-circle main-color fs-4">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h5 class="fw-bold second-color mb-0">{{ __('website.working_hours') }}</h5>
                </div>
                <ul class="list-unstyled mb-0 ps-5 d-grid gap-2 h-100">
                    <li><strong>{{ __('website.saturday') }} – {{ __('website.thursday') }}:</strong>
                        10:00 ص – 9:00 م</li>
                    <li><strong>{{ __('website.friday') }}:</strong> {{ __('website.closed') }}</li>
                </ul>
            </div>
        </div>

        <!-- Our Address -->
        <div class="col-12">
            <div class="p-4 bg-white rounded-5 shadow">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="icon-circle main-color fs-4">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h5 class="fw-bold second-color mb-0">{{ __('website.address') }}</h5>
                </div>
                <ul class="list-unstyled mb-0 ps-5 d-grid gap-2 h-100">
                    
                    @foreach ($site_addresses as $site_address)
                    
                        <li>
                            <a href="https://www.google.com/maps?q={{ urlencode($site_address->address) }}" target="_blank"
                                class="second-color text-decoration-none">
                                {{ $site_address->address }}
                            </a>
                        </li>
                    @endforeach

                </ul>
            </div>
        </div>
    </div>
</div>
