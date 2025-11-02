<!doctype html>
<html amp lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <title>About Us - Tulip | AMP</title>
    <link rel="canonical" href="{{ url('/about') }}">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <meta name="description"
        content="{{ $about->description ?? 'Learn about Tulip\'s mission to provide professional web development and digital marketing services in Egypt.' }}">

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

        .content {
            padding: 3rem 0;
        }

        .about-section {
            background: white;
            border-radius: 10px;
            padding: 3rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .about-section h2 {
            color: #007bff;
            margin-bottom: 1.5rem;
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

            .about-section {
                padding: 2rem 1rem;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>{{ $about->title }}</h1>
            <p>Your Trusted Digital Partner</p>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container">
            <div class="content">
                <div class="about-section">
                    <h2>{{ $about->title2 }}</h2>
                    <p>{{ $about->text ?? 'At Tulip, we are dedicated to helping businesses in Egypt and beyond achieve their digital goals through innovative web development, strategic SEO optimization, and comprehensive digital marketing solutions.' }}
                    </p>
                </div>

                <div class="about-section">
                    <h2>{{ $about->title3 }}</h2>
                    <p>With years of experience in the digital landscape, our team combines technical expertise with
                        creative vision to deliver solutions that not only meet your requirements but exceed your
                        expectations.</p>
                </div>

                @if ($about_structs && $about_structs->count() > 0)
                    @foreach ($about_structs as $section)
                        <div class="about-section">
                            <h2>{{ $section->title }}</h2>
                            <p>{{ $section->text }}</p>
                        </div>
                    @endforeach
                @else
                    <div class="about-section">
                        <h2>Our Commitment</h2>
                        <p>We believe in building long-term partnerships with our clients, providing ongoing support and
                            maintenance to ensure your digital presence continues to grow and evolve with your business.
                        </p>
                    </div>
                @endif

                <div style="text-align: center; margin-top: 2rem;">
                    <a href="{{ url('/') }}" class="cta-button">Back to Home</a>
                    <a href="{{ url('/contact') }}" class="cta-button"
                        style="background: #28a745; margin-left: 1rem;">Contact Us</a>
                </div>
            </div>
        </div>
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
