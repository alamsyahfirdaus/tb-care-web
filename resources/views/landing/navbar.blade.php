<!-- SECTION 1 — NAVBAR (SoftLand Adapted Header) -->
<header id="header" class="landing-navbar" role="banner">
    <div class="landing-container navbar-inner">
        <!-- Brand Logo Official TB Care -->
        <a href="{{ route('portal') }}" class="brand-wrapper" aria-label="Beranda {{ $settings['app_name'] ?? 'TB Care' }}">
            <img src="{{ !empty($settings['logo_url']) ? asset('storage/' . $settings['logo_url']) : asset('assets/img/tbcare.png') }}"
                 alt="{{ $settings['app_name'] ?? 'TB Care' }}"
                 class="brand-logo-img"
                 width="42"
                 height="42">
            <div class="brand-info">
                <span class="brand-name">{{ $settings['app_name'] ?? 'TB Care' }}</span>
                <span class="brand-sub">{{ $settings['tagline'] ?? 'UMTAS Digital Health' }}</span>
            </div>
        </a>

        <!-- Desktop Navigation Links (Dynamic from CMS) -->
        <nav role="navigation" aria-label="Navigasi Utama" class="navmenu">
            <ul class="navbar-nav-links" id="navbarLinks">
                @forelse($navItems ?? [] as $nav)
                    <li class="nav-link-item">
                        <a href="{{ $nav->url }}" @if(!empty($nav->is_external)) target="_blank" rel="noopener noreferrer" @endif>
                            {{ $nav->label }}
                        </a>
                    </li>
                @empty
                    <li class="nav-link-item"><a href="#beranda">Beranda</a></li>
                    <li class="nav-link-item"><a href="#tentang">Tentang</a></li>
                    <li class="nav-link-item"><a href="#fitur">Fitur</a></li>
                    <li class="nav-link-item"><a href="#alur">Alur Kerja</a></li>
                    <li class="nav-link-item"><a href="#manfaat">Manfaat</a></li>
                    <li class="nav-link-item"><a href="#edukasi">Edukasi</a></li>
                    <li class="nav-link-item"><a href="#faq">FAQ</a></li>
                @endforelse
            </ul>
        </nav>

        <!-- Navbar Actions (Login / Dashboard CTA) -->
        <div class="navbar-actions">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-landing btn-landing-primary">
                    <i class="fas fa-th-large" aria-hidden="true"></i>
                    <span>Buka Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn-landing btn-landing-primary">
                    <i class="fas fa-sign-in-alt" aria-hidden="true"></i>
                    <span>Masuk ke TB Care</span>
                </a>
            @endauth
        </div>

        <!-- Accessible Mobile Toggle Button -->
        <button type="button" class="mobile-toggle mobile-nav-toggle" id="mobileToggle" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navbarLinks">
            <i class="fas fa-bars" aria-hidden="true"></i>
        </button>
    </div>
</header>
