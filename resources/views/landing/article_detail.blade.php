<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $article->seo_title ?? ($article->title . ' | TB Care UMTAS') }}</title>

    <meta name="description" content="{{ $article->seo_description ?? Str::limit(strip_tags($article->excerpt ?? $article->content), 155) }}">
    <meta name="author" content="{{ $article->author_name ?? 'Tim Medis TB Care UMTAS' }}">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ $article->canonical_url ?? url()->current() }}">

    <!-- Open Graph Metadata -->
    <meta property="og:title" content="{{ $article->seo_title ?? $article->title }}">
    <meta property="og:description" content="{{ $article->seo_description ?? ($article->excerpt ?? Str::limit(strip_tags($article->content), 150)) }}">
    <meta property="og:type" content="article">
    <meta property="og:url" content="{{ $article->canonical_url ?? url()->current() }}">
    <meta property="og:site_name" content="TB Care UMTAS">
    <meta property="og:locale" content="id_ID">
    <meta property="og:image" content="{{ !empty($article->thumbnail_url) ? asset($article->thumbnail_url) : asset('assets/img/tbcare.png') }}">
    <meta property="article:published_time" content="{{ $article->published_at ? $article->published_at->toIso8601String() : now()->toIso8601String() }}">
    <meta property="article:modified_time" content="{{ $article->updated_at ? $article->updated_at->toIso8601String() : now()->toIso8601String() }}">
    <meta property="article:section" content="{{ $article->category }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $article->seo_title ?? $article->title }}">
    <meta name="twitter:description" content="{{ $article->seo_description ?? ($article->excerpt ?? Str::limit(strip_tags($article->content), 150)) }}">
    <meta name="twitter:image" content="{{ !empty($article->thumbnail_url) ? asset($article->thumbnail_url) : asset('assets/img/tbcare.png') }}">

    <link rel="icon" type="image/png" href="{{ asset('assets/img/tbcare.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/css/landing.css') }}">

    <!-- Schema.org Article Structured Data (JSON-LD) -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "MedicalWebPage",
        "headline": "{{ $article->title }}",
        "description": "{{ $article->seo_description ?? ($article->excerpt ?? Str::limit(strip_tags($article->content), 150)) }}",
        "url": "{{ $article->canonical_url ?? url()->current() }}",
        "datePublished": "{{ $article->published_at ? $article->published_at->toIso8601String() : now()->toIso8601String() }}",
        "dateModified": "{{ $article->updated_at ? $article->updated_at->toIso8601String() : now()->toIso8601String() }}",
        "inLanguage": "id-ID",
        "mainEntityOfPage": "{{ $article->canonical_url ?? url()->current() }}",
        "image": "{{ !empty($article->thumbnail_url) ? asset($article->thumbnail_url) : asset('assets/img/tbcare.png') }}",
        "author": {
            "@type": "Person",
            "name": "{{ $article->author_name ?? 'Tim Medis TB Care UMTAS' }}"
        },
        "publisher": {
            "@type": "Organization",
            "name": "TB Care — Universitas Muhammadiyah Tasikmalaya",
            "logo": {
                "@type": "ImageObject",
                "url": "{{ asset('assets/img/tbcare.png') }}"
            }
        }
    }
    </script>

    @if(!empty($settings['google_analytics_id']))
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
        .article-page-header {
            padding-top: calc(var(--navbar-height) + 3rem);
            padding-bottom: 2.5rem;
            background-color: var(--bg-section-alt);
            border-bottom: 1px solid var(--border-color);
        }
        .article-content-wrapper {
            max-width: 820px;
            margin: 0 auto;
            padding: 3.5rem 1.5rem 5rem 1.5rem;
            line-height: 1.8;
            font-size: 1.0625rem;
        }
        .article-content-wrapper h4 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text-heading);
            margin: 2rem 0 0.75rem 0;
        }
        .article-content-wrapper p {
            margin-bottom: 1.25rem;
            color: #334155;
        }
        .article-content-wrapper ul {
            margin-left: 1.5rem;
            margin-bottom: 1.5rem;
            color: #334155;
        }
        .article-back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body>
    @include('landing.navbar')

    <header class="article-page-header">
        <div class="landing-container">
            <div style="max-width: 820px; margin: 0 auto;">
                <a href="{{ route('portal') }}#edukasi" class="article-back-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda TB Care
                </a>
                <span class="edu-tag" style="display: block;">{{ $article->category }}</span>
                <h1 class="section-title" style="font-size: 2.5rem; margin-bottom: 1rem;">
                    {{ $article->title }}
                </h1>
                <div class="d-flex align-items-center text-secondary text-sm gap-3">
                    <span><i class="fas fa-calendar-alt mr-1 text-primary"></i> {{ $article->formatted_date ?? (is_object($article) && isset($article->published_at) ? date('d M Y', strtotime($article->published_at)) : '20 Nov 2026') }}</span>
                    <span class="mx-2">&bull;</span>
                    <span><i class="fas fa-user-edit mr-1 text-primary"></i> {{ $article->author_name ?? 'Tim Medis TB Care UMTAS' }}</span>
                </div>
            </div>
        </div>
    </header>

    <main class="landing-container">
        <article class="article-content-wrapper">
            @if(!empty($article->excerpt))
                <div class="p-4 mb-4 rounded" style="padding: 1rem 1.25rem; margin-bottom: 1.5rem; border-radius: var(--radius-sm); background-color: var(--primary-light); border-left: 4px solid var(--primary); font-weight: 500; color: var(--primary-dark);">
                    {{ $article->excerpt }}
                </div>
            @endif

            @if(!empty($article->thumbnail_url))
                <div class="mb-4 text-center">
                    <img src="{{ asset($article->thumbnail_url) }}" 
                         alt="{{ $article->thumbnail_alt ?? $article->title }}" 
                         class="img-fluid rounded shadow-sm" 
                         loading="lazy"
                         style="max-height: 420px; width: 100%; object-fit: cover;">
                </div>
            @endif

            <div class="article-body-text">
                {!! $article->content !!}
            </div>

            <div class="mt-4 p-3 rounded" role="note" style="margin-top: 1.5rem; padding: 1rem 1.25rem; background-color: #fffbeb; border: 1px solid #FDE68A; border-left: 4px solid #d97706; border-radius: 6px; font-size: 0.875rem; color: #78350F; line-height: 1.6;">
                <strong>Penafian Medis:</strong> Materi edukasi ini disediakan sebagai informasi kesehatan umum dan tidak menggantikan konsultasi langsung, pemeriksaan dahak/klinis, maupun penetapan pengobatan oleh dokter di Puskesmas atau rumah sakit. Jangan menghentikan atau mengubah obat tanpa arahan dokter.
            </div>

            <hr class="my-5" style="border: 0; border-top: 1px solid var(--border-color); margin: 2.5rem 0;">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <a href="{{ route('portal') }}#edukasi" class="btn-landing btn-landing-outline">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Lihat Artikel Lainnya
                </a>
                <a href="{{ route('portal') }}" class="btn-landing btn-landing-primary">
                    <i class="fas fa-home" aria-hidden="true"></i> Beranda TB Care
                </a>
            </div>
        </article>
    </main>

    @include('landing.footer')
    <script src="{{ asset('assets/dist/js/landing.js') }}"></script>
</body>

</html>
