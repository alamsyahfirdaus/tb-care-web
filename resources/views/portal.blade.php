<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $settings['meta_title'] ?? (($settings['app_name'] ?? 'TB Care') . ' | ' . ($settings['hero_title'] ?? 'Pendamping Pengobatan Tuberkulosis Terintegrasi — UMTAS')) }}</title>

    <!-- Meta Tags SEO & Identitas Produk Dinamis -->
    <meta name="description" content="{{ $settings['meta_description'] ?? ($settings['short_description'] ?? 'TB Care adalah platform kesehatan digital yang diinisiasi oleh Universitas Muhammadiyah Tasikmalaya (UMTAS) untuk mendampingi pasien, keluarga (PMO), dan faskes Puskesmas dalam memantau kepatuhan minum obat Tuberkulosis.') }}">
    <meta name="keywords" content="{{ $settings['meta_keywords'] ?? 'TB Care, Tuberkulosis, TBC, UMTAS, Pengobatan OAT, Kepatuhan Minum Obat, Kader TB, Puskesmas Tasikmalaya, Eliminasi TB' }}">
    <meta name="author" content="Universitas Muhammadiyah Tasikmalaya (UMTAS)">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $settings['canonical_url'] ?? url('/') }}">

    <!-- Open Graph / Facebook / WhatsApp Sharing -->
    <meta property="og:title" content="{{ $settings['meta_title'] ?? (($settings['app_name'] ?? 'TB Care') . ' — ' . ($settings['hero_title'] ?? 'Pendamping Pengobatan Tuberkulosis Terintegrasi')) }}">
    <meta property="og:description" content="{{ $settings['meta_description'] ?? ($settings['hero_subtitle'] ?? 'Mendukung pasien, keluarga, dan petugas kesehatan dalam proses pengobatan Tuberkulosis melalui pemantauan dan pendampingan terarah.') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ $settings['canonical_url'] ?? url('/') }}">
    <meta property="og:site_name" content="{{ $settings['app_name'] ?? 'TB Care' }} UMTAS">
    <meta property="og:locale" content="id_ID">
    <meta property="og:image" content="{{ !empty($settings['og_image_url']) ? asset('storage/' . $settings['og_image_url']) : asset('assets/img/tbcare.png') }}">
    <meta property="og:image:alt" content="{{ $settings['app_name'] ?? 'TB Care' }} Digital Healthcare Platform">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $settings['meta_title'] ?? (($settings['app_name'] ?? 'TB Care') . ' — ' . ($settings['hero_title'] ?? 'Pendamping Pengobatan Tuberkulosis Terintegrasi')) }}">
    <meta name="twitter:description" content="{{ $settings['meta_description'] ?? ($settings['hero_subtitle'] ?? 'Mendukung pasien, keluarga, dan petugas kesehatan dalam proses pengobatan Tuberkulosis melalui pemantauan dan pendampingan terarah.') }}">
    <meta name="twitter:image" content="{{ !empty($settings['og_image_url']) ? asset('storage/' . $settings['og_image_url']) : asset('assets/img/tbcare.png') }}">

    <!-- Favicon & Tipografi Poppins -->
    <link rel="icon" type="image/png" href="{{ !empty($settings['favicon_url']) ? asset('storage/' . $settings['favicon_url']) : asset('assets/img/tbcare.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- SoftLand Vendor CSS Files (Isolated under softland/vendor) -->
    <link rel="stylesheet" href="{{ asset('assets/softland/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/softland/vendor/bootstrap-icons/bootstrap-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/softland/vendor/aos/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/softland/vendor/swiper/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/softland/vendor/glightbox/css/glightbox.min.css') }}">

    <!-- FontAwesome 5 Lokal (Kompatibilitas Ikon CMS) -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Stylesheet Utama Landing Page (SoftLand Adapted with Phase 2 Design System) -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/landing.css') }}?v={{ @filemtime(public_path('assets/dist/css/landing.css')) ?: '16' }}">

    <!-- Schema.org Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "MedicalOrganization",
                "@id": "{{ url('/') }}#organization",
                "name": "{{ $settings['app_name'] ?? 'TB Care' }} — Universitas Muhammadiyah Tasikmalaya",
                "alternateName": "TB Care UMTAS",
                "url": "{{ url('/') }}",
                "logo": {
                    "@type": "ImageObject",
                    "url": "{{ asset('assets/img/tbcare.png') }}",
                    "caption": "Logo Resmi TB Care"
                },
                "address": {
                    "@type": "PostalAddress",
                    "streetAddress": "{{ $settings['contact_address'] ?? 'Jl. Tamansari No. 20' }}",
                    "addressLocality": "Tasikmalaya",
                    "addressRegion": "Jawa Barat",
                    "postalCode": "46196",
                    "addressCountry": "ID"
                },
                "contactPoint": {
                    "@type": "ContactPoint",
                    "telephone": "+{{ $settings['contact_phone'] ?? '62893829624' }}",
                    "contactType": "Customer Support",
                    "availableLanguage": ["id", "en"]
                }
            },
            {
                "@type": "WebSite",
                "@id": "{{ url('/') }}#website",
                "url": "{{ url('/') }}",
                "name": "{{ $settings['app_name'] ?? 'TB Care' }}",
                "description": "{{ $settings['meta_description'] ?? 'Sistem informasi dan pendampingan pengobatan Tuberkulosis terintegrasi persembahan Universitas Muhammadiyah Tasikmalaya.' }}",
                "publisher": {
                    "@id": "{{ url('/') }}#organization"
                },
                "inLanguage": "id-ID"
            },
            {
                "@type": "MedicalWebPage",
                "@id": "{{ url('/') }}#webpage",
                "url": "{{ url('/') }}",
                "name": "{{ $settings['meta_title'] ?? 'TB Care | Pendamping Pengobatan Tuberkulosis Terintegrasi — UMTAS' }}",
                "isPartOf": {
                    "@id": "{{ url('/') }}#website"
                },
                "about": {
                    "@type": "MedicalCondition",
                    "name": "Tuberculosis",
                    "alternateName": "Tuberkulosis (TBC)"
                },
                "inLanguage": "id-ID"
            },
            {
                "@type": "SoftwareApplication",
                "@id": "{{ url('/') }}#software",
                "name": "{{ $settings['app_name'] ?? 'TB Care' }} Mobile",
                "operatingSystem": "Android",
                "applicationCategory": "HealthApplication",
                "downloadUrl": "{{ route('landing.download_android') }}",
                "offers": {
                    "@type": "Offer",
                    "price": "0",
                    "priceCurrency": "IDR"
                },
                "author": {
                    "@id": "{{ url('/') }}#organization"
                }
            }
        ]
    }
    </script>

    @if(!empty($settings['google_analytics_id']))
        <!-- Google Analytics / GTM (Privacy-Preserving Non-Sensitive Measurement) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $settings['google_analytics_id'] }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];
            function gtag(){dataLayer.push(arguments);}
            gtag('js', new Date());
            gtag('config', '{{ $settings['google_analytics_id'] }}', {
                'anonymize_ip': true,
                'allow_google_signals': false,
                'allow_ad_personalization_signals': false
            });
        </script>
    @endif
</head>

<body>
    <!-- Skip to Content for Accessibility (WCAG 2.1 Bypass Blocks) -->
    <a href="#mainContent" class="sr-only sr-only-focusable visually-hidden-focusable">Lewati ke konten utama</a>

    <!-- SECTION 1 — NAVBAR (SoftLand Adapted Header) -->
    @include('landing.navbar')

    <!-- MAIN CONTENT SECTIONS -->
    <main id="mainContent">
        <!-- SECTION 2 — HERO -->
        @include('landing.hero')

        <!-- SECTION 3 — ABOUT TB CARE -->
        @include('landing.about')

        <!-- SECTION 4 — HOW IT WORKS / ALUR PENDAMPINGAN -->
        @include('landing.how_it_works')

        <!-- SECTION 5 — CLINICAL FEATURES -->
        @include('landing.features')

        <!-- SECTION 6 — APP PREVIEW (SoftLand Gallery Slider Adaptation) -->
        @include('landing.app_preview')

        <!-- SECTION 7 — USER BENEFITS (2-Role Comparison) -->
        @include('landing.benefits')

        <!-- SECTION 8 — EDUCATION & LITERASI TB -->
        @include('landing.education')

        <!-- SECTION 9 — ANDROID DOWNLOAD (APK Release Management) -->
        @include('landing.download')

        <!-- SECTION 10 — FAQ ACCORDION -->
        @include('landing.faq')

        <!-- SECTION 11 — FINAL CALL TO ACTION -->
        @include('landing.cta')
    </main>

    <!-- SECTION 12 — FOOTER -->
    @include('landing.footer')

    <!-- ARTICLE READER MODAL -->
    @include('landing.article_modal')

    <!-- Scroll Top Button -->
    <button type="button" id="scroll-top" class="scroll-top" aria-label="Kembali ke atas" title="Kembali ke atas">
        <i class="fas fa-arrow-up" aria-hidden="true"></i>
    </button>

    <!-- Dynamic Articles Data for Modal -->
    <script id="landingArticlesJson" type="application/json">
        {!! json_encode(collect($articles)->keyBy('id')) !!}
    </script>

    <!-- SoftLand Vendor JS Files -->
    <script src="{{ asset('assets/softland/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/softland/vendor/aos/aos.js') }}"></script>
    <script src="{{ asset('assets/softland/vendor/swiper/swiper-bundle.min.js') }}"></script>
    <script src="{{ asset('assets/softland/vendor/glightbox/js/glightbox.min.js') }}"></script>

    <!-- Vanilla JS Interaktif & Analytics Dispatcher -->
    <script src="{{ asset('assets/dist/js/landing.js') }}?v={{ @filemtime(public_path('assets/dist/js/landing.js')) ?: '16' }}"></script>
</body>

</html>
