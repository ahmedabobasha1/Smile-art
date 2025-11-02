<!doctype html>
<html amp lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <title>Our Services - Tulip | AMP</title>
    <link rel="canonical" href="{{ url('/services') }}">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <meta name="description"
        content="Discover our comprehensive range of digital services including web development, SEO, digital marketing, and e-commerce solutions.">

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
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>🛠️ Our Services</h1>
            <p>Comprehensive Digital Solutions</p>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <section class="services">
            <div class="container">
                <h2 style="text-align: center; font-size: 2.5rem; color: #333; margin-bottom: 1rem;">
                    What We Offer
                </h2>
                <p style="text-align: center; font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
                    Professional digital services to grow your business
                </p>

                <div class="service-grid">
                    <div class="service-card">
                        <h3>🚀 Web Development</h3>
                        <p>Custom websites and web applications built with modern technologies and best practices. We
                            create responsive, fast, and user-friendly solutions.</p>
                    </div>

                    <div class="service-card">
                        <h3>🔍 SEO Optimization</h3>
                        <p>Improve your search engine rankings and drive more organic traffic to your website with our
                            proven SEO strategies and techniques.</p>
                    </div>

                    <div class="service-card">
                        <h3>📱 Digital Marketing</h3>
                        <p>Strategic digital marketing campaigns to increase brand awareness, generate leads, and boost
                            your online presence across all platforms.</p>
                    </div>

                    <div class="service-card">
                        <h3>💻 E-commerce Solutions</h3>
                        <p>Complete online store solutions to sell your products and services worldwide with secure
                            payment processing and inventory management.</p>
                    </div>

                    <div class="service-card">
                        <h3>📊 Analytics & Reporting</h3>
                        <p>Data-driven insights to optimize your digital presence and improve ROI with comprehensive
                            analytics and performance tracking.</p>
                    </div>

                    <div class="service-card">
                        <h3>🛡️ Security & Maintenance</h3>
                        <p>Keep your website secure, updated, and running smoothly at all times with our ongoing
                            maintenance and security services.</p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 3rem;">
                    <a href="{{ url('/contact') }}" class="cta-button">Get Started Today</a>
                    <a href="{{ url('/') }}" class="cta-button"
                        style="background: #6c757d; margin-left: 1rem;">Back to Home</a>
                </div>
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
