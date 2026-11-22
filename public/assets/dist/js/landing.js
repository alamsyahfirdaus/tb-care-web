/**
 * TB Care - Modern Digital Healthcare Landing Page Scripts
 * Accessible, Lightweight, Dependency-Free Vanilla JS
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Mobile Navigation Toggle
  const mobileToggle = document.getElementById('mobileToggle');
  const navLinks = document.getElementById('navbarLinks');

  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', function () {
      const isExpanded = mobileToggle.getAttribute('aria-expanded') === 'true';
      mobileToggle.setAttribute('aria-expanded', !isExpanded);
      navLinks.classList.toggle('open');
      
      const icon = mobileToggle.querySelector('i');
      if (icon) {
        if (navLinks.classList.contains('open')) {
          icon.classList.remove('fa-bars');
          icon.classList.add('fa-times');
        } else {
          icon.classList.remove('fa-times');
          icon.classList.add('fa-bars');
        }
      }
    });

    // Close menu when a link is clicked
    const links = navLinks.querySelectorAll('a');
    links.forEach(function (link) {
      link.addEventListener('click', function () {
        if (navLinks.classList.contains('open')) {
          navLinks.classList.remove('open');
          mobileToggle.setAttribute('aria-expanded', 'false');
          const icon = mobileToggle.querySelector('i');
          if (icon) {
            icon.classList.remove('fa-times');
            icon.classList.add('fa-bars');
          }
        }
      });
    });
  }

  // 2. Accessible FAQ Accordion
  const faqButtons = document.querySelectorAll('.faq-question-btn');
  faqButtons.forEach(function (btn) {
    btn.addEventListener('click', function () {
      const item = btn.closest('.faq-item');
      const isAlreadyActive = item.classList.contains('active');

      // Close all items
      document.querySelectorAll('.faq-item').forEach(function (otherItem) {
        otherItem.classList.remove('active');
        const otherBtn = otherItem.querySelector('.faq-question-btn');
        if (otherBtn) {
          otherBtn.setAttribute('aria-expanded', 'false');
        }
      });

      // If it wasn't active, open it
      if (!isAlreadyActive) {
        item.classList.add('active');
        btn.setAttribute('aria-expanded', 'true');
      }
    });
  });

  // 3. Education Article Modal Reader
  const articleModal = document.getElementById('articleModal');
  const modalTitle = document.getElementById('modalArticleTitle');
  const modalCategory = document.getElementById('modalArticleCategory');
  const modalDate = document.getElementById('modalArticleDate');
  const modalAuthor = document.getElementById('modalArticleAuthor');
  const modalContent = document.getElementById('modalArticleContent');
  const closeModalBtns = document.querySelectorAll('[data-close-modal]');

  // Article Database (Static Fallback for Phase 1, dynamic binding in Phase 2)
  const articlesData = {
    '1': {
      title: 'Mengenal Tuberkulosis: Penyebab, Penularan, dan Fakta Medis',
      category: 'Pengetahuan Dasar TB',
      date: '20 November 2026',
      author: 'Tim Medis TB Care UMTAS',
      content: `
        <p><strong>Tuberkulosis (TB)</strong> adalah penyakit menular yang disebabkan oleh bakteri <em>Mycobacterium tuberculosis</em>. Sebagian besar kuman TB menyerang organ paru-paru (TB Paru), namun dapat pula menyerang bagian tubuh lainnya seperti kelenjar getah bening, tulang, selaput otak, dan organ lainnya (TB Ekstra Paru).</p>
        
        <h4>Bagaimana Cara Penularan TB?</h4>
        <p>Kuman TB menular melalui udara saat seorang pasien TB paru yang infeksius batuk, bersin, berbicara, atau meludah tanpa menutup mulut. Percikan renik (<em>droplet nuclei</em>) yang mengandung bakteri TB dapat terhirup oleh orang sehat di sekitarnya.</p>
        
        <h4>Fakta Penting: TB Dapat Disembuhkan!</h4>
        <p>Banyak anggapan keliru di masyarakat bahwa TB adalah penyakit keturunan, kutukan, atau guna-guna. Secara medis, <strong>Tuberkulosis murni disebabkan oleh infeksi bakteri dan DAPAT DISEMBUHKAN SECARA TUNTAS</strong> asalkan pasien mematuhi rangkaian pengobatan Obat Anti Tuberkulosis (OAT) secara disiplin sesuai anjuran dokter.</p>
        
        <h4>Pencegahan di Lingkungan Rumah</h4>
        <ul>
          <li>Pastikan rumah memiliki ventilasi udara yang baik dan terpapar sinar matahari langsung.</li>
          <li>Terapkan etika batuk yang benar: tutup mulut dan hidung dengan lengan atas bagian dalam atau tisu.</li>
          <li>Gunakan masker terutama pada masa awal pengobatan (fase intensif).</li>
          <li>Lakukan skrining dan investigasi kontak erat bagi seluruh anggota keluarga serumah.</li>
        </ul>
      `
    },
    '2': {
      title: 'Gejala Utama TB yang Perlu Diwaspadai Sejak Dini',
      category: 'Gejala & Deteksi',
      date: '18 November 2026',
      author: 'dr. Spesialis Paru — Mitra UMTAS',
      content: `
        <p>Mengetahui gejala klinis Tuberkulosis sejak dini sangat penting agar penegakan diagnosis dan pengobatan dapat segera dimulai sebelum terjadi komplikasi atau penularan ke anggota keluarga.</p>
        
        <h4>Tanda & Gejala Utama:</h4>
        <ul>
          <li><strong>Batuk berdahak terus-menerus:</strong> Berlangsung selama 2 minggu atau lebih, terkadang disertai bercak darah.</li>
          <li><strong>Demam meriang:</strong> Terutama pada sore atau malam hari tanpa penyebab yang jelas.</li>
          <li><strong>Keringat malam hari:</strong> Berkeringat tanpa melakukan aktivitas fisik berat.</li>
          <li><strong>Penurunan berat badan drastis:</strong> Disertai hilangnya nafsu makan dan rasa cepat lelah.</li>
          <li><strong>Nyeri dada atau sesak napas:</strong> Sering dirasakan saat batuk atau menarik napas dalam.</li>
        </ul>
        
        <h4>Langkah Pemeriksaan Medis:</h4>
        <p>Jika Anda atau keluarga mengalami gejala di atas, segera kunjungi fasilitas kesehatan (Puskesmas). Pemeriksaan standar meliputi <strong>Tes Cepat Molekuler (TCM) dahak</strong>, pemeriksaan mikroskopis BTA, serta foto Rontgen dada.</p>
      `
    },
    '3': {
      title: 'Pentingnya Menuntaskan Pengobatan OAT Hingga Sembuh',
      category: 'Pengobatan OAT',
      date: '15 November 2026',
      author: 'Departemen Farmasi & Keperawatan UMTAS',
      content: `
        <p>Pengobatan Tuberkulosis standar membutuhkan waktu minimal <strong>6 bulan berturut-turut</strong> tanpa terputus. Mengapa durasi pengobatan TB begitu lama?</p>
        
        <h4>Dua Fase Penting Pengobatan:</h4>
        <ul>
          <li><strong>Fase Intensif (2 bulan pertama):</strong> Pasien meminum obat setiap hari untuk membunuh sebagian besar kuman TB aktif dan mencegah pasien menularkan kuman kepada orang lain.</li>
          <li><strong>Fase Lanjutan (4 bulan berikutnya):</strong> Bertujuan membunuh sisa kuman TB yang bersifat 'dorman' (tertidur) agar tidak terjadi kekambuhan (relapse).</li>
        </ul>
        
        <h4>Bahaya Putus Obat: Resistensi Obat (TB-RO / MDR-TB)</h4>
        <p>Banyak pasien merasa tubuhnya sudah sehat setelah 1-2 bulan pengobatan lalu menghentikan konsumsi obat sendiri. Tindakan ini sangat berbahaya! Kuman TB yang tersisa dapat bermutasi menjadi kebal terhadap obat lini pertama. Pengobatan TB Resisten Obat memerlukan waktu jauh lebih panjang (18-24 bulan) dengan obat yang lebih kompleks.</p>
        <p><strong>Aplikasi TB Care</strong> hadir untuk mendampingi Anda setiap hari melalui pengingat otomatis dan verifikasi kader agar tidak ada satu dosis pun yang terlewat.</p>
      `
    },
    '4': {
      title: 'Mitos dan Fakta Seputar TB di Masyarakat',
      category: 'Edukasi Komunitas',
      date: '12 November 2026',
      author: 'Tim Promosi Kesehatan Komunitas TB Care',
      content: `
        <p>Stigma sosial terhadap penderita Tuberkulosis sering kali berakar dari informasi yang keliru. Mari luruskan beberapa mitos yang sering beredar:</p>
        
        <h4>Mitos 1: "TB adalah penyakit keturunan."</h4>
        <p><strong>FAKTA:</strong> TB sama sekali bukan penyakit genetika atau keturunan. TB adalah penyakit infeksi bakteri menular. Jika beberapa anggota keluarga serumah terkena TB, hal itu disebabkan penularan melalui droplet udara di lingkungan tempat tinggal yang sama.</p>
        
        <h4>Mitos 2: "TB menular lewat piring, sendok, atau jabat tangan."</h4>
        <p><strong>FAKTA:</strong> Kuman TB tidak menular melalui peralatan makan, air minum, atau kontak fisik jabat tangan. Penularan terjadi hanya melalui udara ketika droplet dahak penderita terhirup ke saluran napas.</p>
        
        <h4>Mitos 3: "Pasien TB harus diisolasi dan dijauhi seumur hidup."</h4>
        <p><strong>FAKTA:</strong> Pasien yang telah menjalani pengobatan teratur selama 2-3 minggu umumnya sudah tidak lagi infeksius atau menularkan kuman ke orang lain. Pasien membutuhkan dukungan moral dan pendampingan keluarga, bukan pengucilan.</p>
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
        modalDate.textContent = article.formatted_date || article.date || '-';
        modalAuthor.textContent = article.author_name || article.author || 'Tim Medis TB Care UMTAS';
        modalContent.innerHTML = article.content;

        articleModal.classList.add('show');
        document.body.style.overflow = 'hidden';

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

  // 4. Privacy-First Analytics Dispatcher
  // Strictly collects only non-sensitive, aggregated interaction events
  // Never collects patient data, health information, or medical records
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
});
