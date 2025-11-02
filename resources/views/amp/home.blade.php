<!doctype html>
<html ⚡ lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <title>{{ $settings->site_name ?? 'Tulip' }} - Professional Web Services | AMP</title>
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <meta name="description"
        content="{{ $settings->site_description ?? 'Professional web development, SEO, and digital marketing services in Egypt. We help businesses grow online with cutting-edge technology and proven strategies.' }}">

    <!-- AMP CSS Boilerplate -->
    <style amp-boilerplate>
        body {
            -webkit-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            -moz-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            -ms-animation: -amp-start 8s steps(1, end) 0s 1 normal both;
            animation: -amp-start 8s steps(1, end) 0s 1 normal both
        }

        @-webkit-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @-moz-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @-ms-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @-o-keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }

        @keyframes -amp-start {
            from {
                visibility: hidden
            }

            to {
                visibility: visible
            }
        }
    </style>
    <noscript>
        <style amp-boilerplate>
            body {
                -webkit-animation: none;
                -moz-animation: none;
                -ms-animation: none;
                animation: none
            }
        </style>
    </noscript>

    <!-- Custom AMP CSS -->
    <style amp-custom>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            line-height: 1.6;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }

        .header {
            background: #007bff;
            color: white;
            padding: 2rem 1rem;
            text-align: center;
        }

        .header h1 {
            margin: 0 0 1rem 0;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .header p {
            margin: 0;
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .services {
            padding: 3rem 0;
        }

        .service-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .service-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .service-card h3 {
            color: #007bff;
            margin-bottom: 1rem;
        }

        .contact-section {
            background: #f8f9fa;
            padding: 3rem 0;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-top: 2rem;
        }

        .contact-card {
            background: white;
            border-radius: 10px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .contact-card h3 {
            color: #007bff;
            margin-bottom: 1rem;
        }

        .contact-info {
            margin: 0.5rem 0;
        }

        .contact-info a {
            color: #007bff;
            text-decoration: none;
            font-weight: 600;
        }

        .footer {
            background: #343a40;
            color: white;
            text-align: center;
            padding: 2rem 0;
            margin-top: 3rem;
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            .service-grid {
                grid-template-columns: 1fr;
            }

            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "{{ $settings->site_name ?? 'Tulip' }}",
        "url": "{{ url('/') }}",
        "description": "{{ $settings->site_description ?? 'Professional web development, SEO, and digital marketing services in Egypt' }}",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "Egypt"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+20-xxx-xxx-xxxx",
            "contactType": "customer service"
        }
    }
    </script>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>{{ $settings->site_name ?? 'My Website' }}</h1>
            <p>{{ $settings->site_description ?? 'Professional Web Services & Digital Solutions' }}</p>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Services Section -->
        <section class="services">
            <div class="container">
                <h2 style="text-align: center; font-size: 2.5rem; color: #333; margin-bottom: 1rem;">
                    {{ __('website.our_services') }}
                </h2>
                <div class="service-grid">
                    @foreach ($services as $service)
                        <div class="service-card">
                            <h3>{{ $service->name }}</h3>
                            <p>{{ $service->short_desc }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section class="contact-section">
            <div class="container">
                <h2 style="text-align: center; font-size: 2.5rem; color: #333; margin-bottom: 1rem;">
                    {{ __('website.contact_us') }}
                </h2>
                <div class="contact-grid">
                    @if ($phones && $phones->count() > 0)
                        @foreach ($phones as $phone)
                            <div class="contact-card">
                                <h3>📞 {{ $phone->name ?? 'اتصل بنا' }}</h3>
                                <div class="contact-info">
                                    <a href="tel:{{ $phone->phone }}">{{ $phone->phone }}</a>
                                </div>
                                @if ($phone->email)
                                    <div class="contact-info">
                                        <a href="mailto:{{ $phone->email }}">{{ $phone->email }}</a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="contact-card">
                            <h3>📞 اتصل بنا</h3>
                            <div class="contact-info">
                                <a href="tel:+20-xxx-xxx-xxxx">+20-xxx-xxx-xxxx</a>
                            </div>
                        </div>
                    @endif

                    @if ($site_addresses && $site_addresses->count() > 0)
                        @foreach ($site_addresses as $address)
                            <div class="contact-card">
                                <h3>📍 {{ $address->title ?? 'العنوان' }}</h3>
                                <div class="contact-info">
                                    {{ $address->address }}
                                </div>
                                @if ($address->email)
                                    <div class="contact-info">
                                        <a href="mailto:{{ $address->email }}">{{ $address->email }}</a>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    @else
                        <div class="contact-card">
                            <h3>📍 العنوان</h3>
                            <div class="contact-info">
                                القاهرة، مصر
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} {{ $settings->site_name ?? 'Tulip' }}. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>
