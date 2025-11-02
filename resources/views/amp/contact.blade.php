<!doctype html>
<html amp lang="{{ app()->getLocale() }}">

<head>
    <meta charset="utf-8">
    <script async src="https://cdn.ampproject.org/v0.js"></script>
    <title>Contact Us - Tulip | AMP</title>
    <link rel="canonical" href="{{ url('/contact') }}">
    <meta name="viewport" content="width=device-width,minimum-scale=1,initial-scale=1">
    <meta name="description"
        content="Get in touch with Tulip for professional web development and digital marketing services. Contact us today for a free consultation.">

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

        .contact-section {
            padding: 3rem 0;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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
            margin: 1rem 0;
        }

        .contact-info strong {
            color: #333;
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

            .contact-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <!-- Header -->
    <header class="header">
        <div class="container">
            <h1>📞 Contact Us</h1>
            <p>Let's Start Your Digital Journey</p>
        </div>
    </header>

    <!-- Main Content -->
    <main>
        <section class="contact-section">
            <div class="container">
                <h2 style="text-align: center; font-size: 2.5rem; color: #333; margin-bottom: 1rem;">
                    Get In Touch
                </h2>
                <p style="text-align: center; font-size: 1.1rem; color: #666; margin-bottom: 2rem;">
                    Ready to transform your business? Contact us today for a free consultation.
                </p>

                <div class="contact-grid">
                    <div class="contact-card">
                        <h3>📧 Email Us</h3>
                        <div class="contact-info">
                            <strong>General Inquiries:</strong><br>
                            info@tulip.com
                        </div>
                        <div class="contact-info">
                            <strong>Support:</strong><br>
                            support@tulip.com
                        </div>
                    </div>

                    <div class="contact-card">
                        <h3>📱 Call Us</h3>
                        <div class="contact-info">
                            <strong>Phone:</strong><br>
                            +20-xxx-xxx-xxxx
                        </div>
                        <div class="contact-info">
                            <strong>WhatsApp:</strong><br>
                            +20-xxx-xxx-xxxx
                        </div>
                    </div>

                    <div class="contact-card">
                        <h3>📍 Visit Us</h3>
                        <div class="contact-info">
                            <strong>Address:</strong><br>
                            Cairo, Egypt
                        </div>
                        <div class="contact-info">
                            <strong>Hours:</strong><br>
                            Sun - Thu: 9AM - 6PM
                        </div>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 3rem;">
                    <a href="mailto:info@tulip.com" class="cta-button">Send Email</a>
                    <a href="tel:+20-xxx-xxx-xxxx" class="cta-button"
                        style="background: #28a745; margin-left: 1rem;">Call Now</a>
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
