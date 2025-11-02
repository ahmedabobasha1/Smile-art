<!doctype html>
<html amp lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <title>Tulip - Professional Web Services | AMP</title>
    <link rel="canonical" href="{{ url('/') }}">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <meta name="description"
        content="Professional web development, SEO, and digital marketing services in Egypt. We help businesses grow online with cutting-edge technology and proven strategies.">

    <!-- AMP CSS -->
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
            background: linear-gradient(135deg, #007bff, #0056b3);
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
            transition: transform 0.3s ease;
        }

        .service-card:hover {
            transform: translateY(-5px);
        }

        .service-card h3 {
            color: #007bff;
            margin-bottom: 1rem;
        }

        .cta-button {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            margin-top: 1rem;
            transition: background-color 0.3s ease;
        }

        .cta-button:hover {
            background: #0056b3;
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
        }
    </style>

    <!-- Schema.org structured data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "Tulip",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/website/images/logo.png') }}",
        "description": "Professional web development, SEO, and digital marketing services in Egypt",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "Egypt"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "telephone": "+20-xxx-xxx-xxxx",
            "contactType": "customer service"
        },
        "sameAs": [
            "https://facebook.com/tulip",
            "https://twitter.com/tulip",
            "https://linkedin.com/company/tulip"
        ]
    }
    </script>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>🌷 Tulip</h1>
            <p>Professional Web Services & Digital Solutions</p>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <!-- Hero Section -->
        <section class="hero">
            <div class="container">
                <div style="text-align: center; padding: 3rem 0;">
                    <h2 style="font-size: 2rem; color: #333; margin-bottom: 1rem;">
                        Transform Your Business Online
                    </h2>
                    <p style="font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
                        We help businesses grow with cutting-edge web development, SEO optimization, and digital
                        marketing strategies.
                    </p>
                    <a href="{{ url('/') }}" class="cta-button">Get Started Today</a>
                </div>
            </div>
        </section>

        <!-- Services Section -->
        <section class="services">
            <div class="container">
                <h2 style="text-align: center; font-size: 2.5rem; color: #333; margin-bottom: 1rem;">
                    Our Services
                </h2>
                <p style="text-align: center; font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
                    Comprehensive digital solutions to grow your business
                </p>

                <div class="service-grid">
                    <div class="service-card">
                        <h3>🚀 Web Development</h3>
                        <p>Custom websites and web applications built with modern technologies and best practices.</p>
                    </div>

                    <div class="service-card">
                        <h3>🔍 SEO Optimization</h3>
                        <p>Improve your search engine rankings and drive more organic traffic to your website.</p>
                    </div>

                    <div class="service-card">
                        <h3>📱 Digital Marketing</h3>
                        <p>Strategic digital marketing campaigns to increase brand awareness and generate leads.</p>
                    </div>

                    <div class="service-card">
                        <h3>💻 E-commerce Solutions</h3>
                        <p>Complete online store solutions to sell your products and services worldwide.</p>
                    </div>

                    <div class="service-card">
                        <h3>📊 Analytics & Reporting</h3>
                        <p>Data-driven insights to optimize your digital presence and improve ROI.</p>
                    </div>

                    <div class="service-card">
                        <h3>🛡️ Security & Maintenance</h3>
                        <p>Keep your website secure, updated, and running smoothly at all times.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CTA Section -->
        <section style="background: #007bff; color: white; padding: 3rem 0; text-align: center;">
            <div class="container">
                <h2 style="margin-bottom: 1rem;">Ready to Grow Your Business?</h2>
                <p style="margin-bottom: 2rem; opacity: 0.9;">
                    Let's discuss how we can help you achieve your digital goals
                </p>
                <a href="{{ url('/contact') }}" class="cta-button" style="background: white; color: #007bff;">
                    Contact Us Now
                </a>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} Tulip. All rights reserved.</p>
            <p>Professional Web Services in Egypt</p>
        </div>
    </footer>
</body>

</html>
