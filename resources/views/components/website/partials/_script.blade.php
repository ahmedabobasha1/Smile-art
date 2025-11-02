            <!-- Javascript -->
        <script src="{{ Path::js('bootstrap.min.js')}}"></script>
        <script src="{{ Path::js('jquery.min.js')}}"></script>
        <script src="{{ Path::js('splitting.min.js')}}"></script>
        <script src="{{ Path::js('swiper-bundle.min.js')}}"></script>
        <script src="{{ Path::js('carousel.js')}}"></script>
        <script src="{{ Path::js('counter.js')}}"></script>
    
        <script src="{{ Path::js('infinityslide.js')}}"></script>
        <script src="{{ Path::js('odometer.min.js')}}"></script>
    
        <script src="{{ Path::js('parallaxie.js')}}"></script>
    
        <script src="{{ Path::js('jquery.nice-select.min.js')}}"></script>
        <script src="{{ Path::js('ScrollSmooth.js')}}"></script>
        <script src="{{ Path::js('main.js')}}"></script>
        <script src="{{ Path::js('ScrollTrigger.min.js')}}"></script>
        <script src="{{ Path::js('SplitText.min.js')}}"></script>
        <script src="{{ Path::js('gsap.min.js')}}"></script>
        <script src="{{ Path::js('handleGsap.js')}}"></script>
        <!-- End Javascript -->

       
 <!-- Toastr JS -->
 <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

 <x-dashboard.partials.toastr-notifications />

    <script>
        let recaptchaLoaded = false;

        function loadRecaptcha() {
            if (recaptchaLoaded) return;
            recaptchaLoaded = true;

            const script = document.createElement('script');
            script.src = "https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoadCallback&render=explicit";
            script.async = true;
            script.defer = true;
            document.body.appendChild(script);
        }

        function onRecaptchaLoadCallback() {
            grecaptcha.render(document.querySelector('.g-recaptcha'), {
                'sitekey': "{{ config('captcha.sitekey') }}"
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            const form = document.querySelector(".contact-form");
            if (form) {
                form.addEventListener("focusin", loadRecaptcha, {
                    once: true
                });
            }
        });
    </script>
