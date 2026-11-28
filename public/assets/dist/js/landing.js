/**
 * TB Care - Modern Digital Healthcare Landing Page Scripts
 * Integrates SoftLand Interactivity (AOS, Swiper, GLightbox, Sticky Header)
 * with TB Care Vanilla JS (Accessible FAQ, Article Reader Modal, Privacy-First Analytics)
 */

document.addEventListener('DOMContentLoaded', function () {
  "use strict";

  // =========================================================================
  // 1. STICKY HEADER ON SCROLL
  // =========================================================================
  const navbar = document.querySelector('.landing-navbar') || document.querySelector('#header');
  const scrollTopBtn = document.getElementById('scroll-top') || document.querySelector('.scroll-top');

  function handleScroll() {
    const scrollY = window.scrollY || window.pageYOffset;

    // Toggle navbar .scrolled
    if (navbar) {
      if (scrollY > 50) {
        navbar.classList.add('scrolled');
      } else {
        navbar.classList.remove('scrolled');
      }
    }

    // Toggle scroll top button
    if (scrollTopBtn) {
      if (scrollY > 200) {
        scrollTopBtn.classList.add('active');
      } else {
        scrollTopBtn.classList.remove('active');
      }
    }
  }

  window.addEventListener('scroll', handleScroll, { passive: true });
  handleScroll(); // Initial check

  if (scrollTopBtn) {
    scrollTopBtn.addEventListener('click', function (e) {
      e.preventDefault();
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }

  // =========================================================================
  // 2. MOBILE NAVIGATION TOGGLE (Supports SoftLand & TB Care)
  // =========================================================================
  const mobileToggle = document.getElementById('mobileToggle') || document.querySelector('.mobile-nav-toggle');
  const navLinks = document.getElementById('navbarLinks') || document.querySelector('.navmenu ul') || document.querySelector('.navbar-nav-links');

  if (mobileToggle) {
    mobileToggle.addEventListener('click', function () {
      const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
      mobileToggle.setAttribute('aria-expanded', !isExpanded);

      if (navLinks) {
        navLinks.classList.toggle('open');
      }
      document.body.classList.toggle('mobile-nav-active');

      // Toggle FontAwesome or Bootstrap Icon
      const icon = mobileToggle.querySelector('i');
      if (icon) {
        if (icon.classList.contains('fa-bars')) {
          icon.classList.remove('fa-bars');
          icon.classList.add('fa-times');
        } else if (icon.classList.contains('fa-times')) {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        } else if (icon.classList.contains('bi-list')) {
          icon.classList.remove('bi-list');
          icon.classList.add('bi-x');
        } else if (icon.classList.contains('bi-x')) {
          icon.classList.remove('bi-x');
          icon.classList.add('bi-list');
        }
      }
    });
  }

  // Close menu when a link is clicked
  if (navLinks) {
    const links = navLinks.querySelectorAll('a');
    links.forEach(function (link) {
      link.addEventListener('click', function () {
        if (navLinks.classList.contains('open') || document.body.classList.contains('mobile-nav-active')) {
          navLinks.classList.remove('open');
          document.body.classList.remove('mobile-nav-active');
          if (mobileToggle) {
            mobileToggle.setAttribute('aria-expanded', 'false');
            const icon = mobileToggle.querySelector('i');
            if (icon) {
              if (icon.classList.contains('fa-times')) {
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
              } else if (icon.classList.contains('bi-x')) {
                icon.classList.remove('bi-x');
                icon.classList.add('bi-list');
              }
            }
          }
        }
      });
    });
  }

  // =========================================================================
  // 3. ACCESSIBLE FAQ ACCORDION (SoftLand & TB Care compatible)
  // =========================================================================
  const faqTriggers = [];
  document.querySelectorAll('.faq-item').forEach(function (item) {
    const trigger = item.querySelector('.faq-question-btn') || item.querySelector('h3');
    if (trigger) {
      faqTriggers.push(trigger);
    }
  });

  faqTriggers.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const item = btn.closest('.faq-item');
      if (!item) return;

      const isAlreadyActive = item.classList.contains('active') || item.classList.contains('faq-active');

      // Close all items
      document.querySelectorAll('.faq-item').forEach(function (otherItem) {
        otherItem.classList.remove('active');
        otherItem.classList.remove('faq-active');
        const otherBtn = otherItem.querySelector('.faq-question-btn');
        if (otherBtn) {
          otherBtn.setAttribute('aria-expanded', 'false');
        }
      });

      // If it wasn't active, open it
      if (!isAlreadyActive) {
        item.classList.add('active');
        item.classList.add('faq-active');
        const activeBtn = item.querySelector('.faq-question-btn');
        if (activeBtn) {
          activeBtn.setAttribute('aria-expanded', 'true');
        }
      }
    });
  });

  // =========================================================================
  // 4. EDUCATION ARTICLE MODAL READER
  // =========================================================================
  const articleModal = document.getElementById('articleModal');
  const modalTitle = document.getElementById('modalArticleTitle');
  const modalCategory = document.getElementById('modalArticleCategory');
  const modalDate = document.getElementById('modalArticleDate');
  const modalAuthor = document.getElementById('modalArticleAuthor');
  const modalContent = document.getElementById('modalArticleContent');
  const closeModalBtns = document.querySelectorAll('[data-close-modal]');
  let lastFocusedElement = null;

  // Static Fallback for Article Reader
  const articlesData = {
    '1': {
      title: 'Mengenal Tuberkulosis: Penyebab, Penularan, dan Fakta Medis',
      category: 'Pengetahuan Dasar',
      date: '20 Nov 2026',
      author: 'Tim Konten TB Care UMTAS (Perlu Verifikasi Medis)',
      content: `
        <p><strong>Tuberkulosis (TB)</strong> adalah penyakit menular yang disebabkan oleh bakteri <em>Mycobacterium tuberculosis</em>. Sebagian besar kuman TB menyerang paru-paru (TB Paru), namun dapat pula menyerang organ tubuh lainnya (TB Ekstra Paru).</p>
        <h4>Bagaimana Cara Penularan TB?</h4>
        <p>Kuman TB dapat menular melalui udara saat pasien TB paru yang masih infeksius batuk, bersin, berbicara, atau meludah tanpa menerapkan etika batuk. Percikan renik di udara berisiko terhirup oleh orang di sekitarnya.</p>
        <h4>Fakta Penting Seputar Penyembuhan</h4>
        <p>TB bukanlah penyakit keturunan maupun kutukan. TB merupakan infeksi bakteri yang dapat ditangani dan disembuhkan melalui konsumsi Obat Anti Tuberkulosis (OAT) secara teratur sesuai evaluasi dokter.</p>
        <h4>Langkah Pencegahan di Lingkungan Rumah</h4>
        <ul>
          <li>Upayakan ventilasi udara rumah baik dan mendapat pencahayaan matahari cukup.</li>
          <li>Terapkan etika batuk yang benar: tutup mulut dan hidung dengan tisu atau siku bagian dalam.</li>
          <li>Gunakan masker sesuai anjuran petugas kesehatan, terutama pada tahap awal pengobatan.</li>
          <li>Lakukan pemeriksaan kontak serumah di fasilitas kesehatan bila diarahkan petugas Puskesmas.</li>
        </ul>
      `
    }
  };

  const openArticleBtns = document.querySelectorAll('[data-article-id]');
  openArticleBtns.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const articleId = btn.getAttribute('data-article-id');
      
      // Ambil data dinamis dari embedded JSON jika tersedia, atau gunakan static fallback
      let article = null;
      const jsonEl = document.getElementById('landingArticlesJson');
      if (jsonEl) {
        try {
          const parsed = JSON.parse(jsonEl.textContent);
          article = parsed[articleId] || null;
        } catch (e) {}
      }

      if (!article) {
        article = articlesData[articleId];
      }

      if (article && articleModal) {
        modalTitle.textContent = article.title;
        modalCategory.textContent = article.category;
        let displayDate = article.formatted_date || article.date || '';
        if (!displayDate && article.published_at) {
          const parsedDate = new Date(article.published_at);
          if (!isNaN(parsedDate.getTime())) {
            displayDate = parsedDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
          }
        }
        modalDate.textContent = displayDate || '-';
        modalAuthor.textContent = article.author_name || article.author || 'Tim Konten TB Care UMTAS';
        modalContent.innerHTML = article.content;

        lastFocusedElement = document.activeElement;
        articleModal.classList.add('show');
        document.body.style.overflow = 'hidden';

        // Focus close button for accessible keyboard navigation
        const closeBtn = articleModal.querySelector('.btn-close-modal');
        if (closeBtn) {
          setTimeout(function () { closeBtn.focus(); }, 50);
        }

        // Track article view in modal
        if (window.TBCareAnalytics) {
          window.TBCareAnalytics.track('article_view', {
            article_slug: article.slug || ('article-' + articleId),
            article_title: article.title
          });
        }
      }
    });
  });

  function closeModal() {
    if (articleModal) {
      articleModal.classList.remove('show');
      document.body.style.overflow = '';
      if (lastFocusedElement && typeof lastFocusedElement.focus === 'function') {
        lastFocusedElement.focus();
      }
    }
  }

  closeModalBtns.forEach(function (btn) {
    btn.addEventListener('click', closeModal);
  });

  if (articleModal) {
    articleModal.addEventListener('click', function (e) {
      if (e.target === articleModal) {
        closeModal();
      }
    });
  }

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && articleModal && articleModal.classList.contains('show')) {
      closeModal();
    }
  });

  // =========================================================================
  // 5. PRIVACY-FIRST ANALYTICS DISPATCHER (Strictly Non-Sensitive)
  // =========================================================================
  window.TBCareAnalytics = {
    track: function (eventName, params) {
      params = params || {};
      const safeData = {
        event_name: eventName,
        page_path: window.location.pathname,
        page_title: document.title,
        timestamp: new Date().toISOString()
      };

      if (params.button_name) safeData.button_name = String(params.button_name).substring(0, 80);
      if (params.article_slug) safeData.article_slug = String(params.article_slug).substring(0, 100);
      if (params.article_title) safeData.article_title = String(params.article_title).substring(0, 120);
      if (params.download_version) safeData.download_version = String(params.download_version).substring(0, 40);

      // Forward to Google Analytics gtag if configured
      if (typeof window.gtag === 'function') {
        window.gtag('event', eventName, safeData);
      }

      // Internal event dispatch for custom integration or listeners
      window.dispatchEvent(new CustomEvent('tbcare:analytics', {
        detail: safeData
      }));
    }
  };

  // Track initial page_view event
  window.TBCareAnalytics.track('page_view', {});

  // Track CTA and interactive clicks
  document.querySelectorAll('[data-analytics]').forEach(function (el) {
    el.addEventListener('click', function () {
      const eventType = el.getAttribute('data-analytics') || 'click';
      const name = el.getAttribute('data-analytics-name') || el.innerText.trim();
      const slug = el.getAttribute('data-analytics-slug');
      const version = el.getAttribute('data-analytics-version');

      window.TBCareAnalytics.track(eventType, {
        button_name: name,
        article_slug: slug,
        download_version: version
      });
    });
  });

  // =========================================================================
  // 6. SOFTLAND VENDOR LIBRARY INITIALIZATIONS (AOS, Swiper, GLightbox)
  // =========================================================================
  // Animate on Scroll (AOS)
  if (typeof AOS !== 'undefined') {
    AOS.init({
      duration: 500,
      easing: 'ease-in-out',
      once: true,
      mirror: false
    });
  }

  // Swiper Slider Init (App Preview Gallery)
  if (typeof Swiper !== 'undefined') {
    const swiperEl = document.querySelector('.init-swiper');
    if (swiperEl) {
      new Swiper(swiperEl, {
        loop: true,
        speed: 600,
        autoplay: {
          delay: 4000,
          disableOnInteraction: false
        },
        slidesPerView: "auto",
        centeredSlides: true,
        pagination: {
          el: ".swiper-pagination",
          type: "bullets",
          clickable: true
        },
        breakpoints: {
          320: {
            slidesPerView: 1,
            spaceBetween: 20
          },
          768: {
            slidesPerView: 2,
            spaceBetween: 25
          },
          1200: {
            slidesPerView: 3,
            spaceBetween: 30
          }
        }
      });
    }
  }

  // GLightbox Lightbox Init
  if (typeof GLightbox !== 'undefined') {
    GLightbox({
      selector: '.glightbox'
    });
  }
});
