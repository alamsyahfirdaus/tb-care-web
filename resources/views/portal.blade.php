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

    <!-- FontAwesome 5 Lokal -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">

    <!-- Stylesheet Utama Landing Page -->
    <link rel="stylesheet" href="{{ asset('assets/dist/css/landing.css') }}">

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

    <style>
        /* Aksesibilitas: Skip Link */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }
        .sr-only-focusable:focus {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 9999;
            width: auto;
            height: auto;
            padding: 0.75rem 1.25rem;
            background-color: var(--primary);
            color: #FFFFFF;
            border-radius: var(--radius-sm);
            box-shadow: var(--shadow-lg);
            text-decoration: none;
            clip: auto;
            white-space: normal;
        }
    </style>
</head>

<body>
    <!-- Skip to Content for Accessibility -->
    <a href="#mainContent" class="sr-only sr-only-focusable">Lewati ke konten utama</a>

    <!-- SECTION 1 — NAVBAR -->
    @include('landing.navbar')

    <!-- MAIN SECTIONS -->
    <main id="mainContent">
        <!-- SECTION 2 — HERO -->
        @include('landing.hero')

        <!-- SECTION 3 — ABOUT TB CARE -->
        @include('landing.about')

        <!-- SECTION 4 — FEATURE SHOWCASE -->
        @include('landing.features')

        <!-- SECTION 5 — HOW IT WORKS -->
        @include('landing.how_it_works')

        <!-- SECTION 6 — USER BENEFITS -->
        @include('landing.benefits')

        <!-- SECTION 7 — EDUCATION -->
        @include('landing.education')

        <!-- SECTION 8 — FAQ -->
        @include('landing.faq')

        <!-- SECTION — ANDROID DOWNLOAD -->
        @include('landing.download')

        <!-- SECTION 9 — FINAL CTA -->
        @include('landing.cta')
    </main>

    <!-- SECTION 10 — FOOTER -->
    @include('landing.footer')

    <!-- ARTICLE READER MODAL -->
    @include('landing.article_modal')

    <!-- Dynamic Articles Data for Modal -->
    <script id="landingArticlesJson" type="application/json">
        {!! json_encode(collect($articles)->keyBy('id')) !!}
    </script>

    <!-- Vanilla JS Interaktif -->
    <script src="{{ asset('assets/dist/js/landing.js') }}"></script>
</body>

</html>
