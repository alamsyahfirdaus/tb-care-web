<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Permohonan Penghapusan Akun & Data | TB Care</title>

    <!-- Meta Tags SEO & Transparansi Google Play -->
    <meta name="description" content="Halaman resmi permohonan penghapusan akun dan data pribadi pengguna aplikasi TB Care Universitas Muhammadiyah Tasikmalaya (UMTAS).">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="{{ url('/account-deletion') }}">

    <!-- Open Graph Metadata -->
    <meta property="og:title" content="Permohonan Penghapusan Akun & Data | TB Care">
    <meta property="og:description" content="Layanan resmi pengajuan permohonan penghapusan akun dan data pribadi pengguna platform TB Care.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/account-deletion') }}">
    <meta property="og:image" content="{{ asset('assets/img/tbcare.png') }}">

    <!-- Favicon & Tipografi -->
    <link rel="icon" type="image/png" href="{{ asset('assets/img/tbcare.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --bg-body: #f8fafc;
            --text-main: #1f2937;
            --text-muted: #4b5563;
            --border-color: #e5e7eb;
            --primary: #2955ae;
            --primary-dark: #1e3f85;
            --danger: #DC2626;
            --success: #16A34A;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-main);
            line-height: 1.7;
            font-size: 0.95rem;
            padding-bottom: 60px;
        }

        .header {
            background-color: #ffffff;
            border-bottom: 1px solid var(--border-color);
            padding: 16px 24px;
        }

        .header-inner {
            max-width: 760px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            font-weight: 700;
            font-size: 1.15rem;
            color: var(--primary);
            text-decoration: none;
        }

        .main-container {
            max-width: 760px;
            margin: 32px auto;
            padding: 0 20px;
        }

        .card {
            background-color: #ffffff;
            border-radius: 16px;
            border: 1px solid var(--border-color);
            padding: 32px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 12px;
        }

        p {
            color: var(--text-muted);
            margin-bottom: 16px;
        }

        .notice-box {
            background-color: #fef2f2;
            border-left: 4px solid var(--danger);
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            color: #991b1b;
        }

        .info-box {
            background-color: #eff6ff;
            border-left: 4px solid var(--primary);
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            font-size: 0.9rem;
            color: #1e40af;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 8px;
            color: var(--text-main);
        }

        input[type="text"],
        textarea {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--border-color);
            border-radius: 10px;
            font-family: inherit;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.2s;
        }

        input[type="text"]:focus,
        textarea:focus {
            border-color: var(--primary);
        }

        .btn-submit {
            background-color: var(--danger);
            color: #ffffff;
            border: none;
            padding: 14px 24px;
            font-size: 1rem;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            width: 100%;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #b91c1c;
        }

        .alert-success {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .alert-danger {
            background-color: #fef2f2;
            border: 1px solid #fecaca;
            color: #991b1b;
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 24px;
        }

        .footer-links {
            margin-top: 24px;
            text-align: center;
            font-size: 0.85rem;
        }

        .footer-links a {
            color: var(--primary);
            text-decoration: none;
            margin: 0 10px;
        }

        .footer-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <header class="header">
        <div class="header-inner">
            <a href="{{ route('portal') }}" class="brand">TB Care UMTAS</a>
            <a href="{{ route('privacy-policy') }}" style="color: var(--primary); text-decoration: none; font-size: 0.9rem;">Kebijakan Privasi</a>
        </div>
    </header>

    <main class="main-container">
        <div class="card">
            <h1>Permohonan Penghapusan Akun & Data Pengguna</h1>
            <p>
                Sesuai dengan <strong>Google Play User Data Policy</strong> dan komitmen perlindungan privasi pengguna, Anda berhak mengajukan penghapusan akun aplikasi TB Care dan data pribadi yang terkait.
            </p>

            <div class="notice-box">
                <strong>Pemberitahuan Retensi Medis Hukum:</strong><br>
                Sesuai Peraturan Menteri Kesehatan Republik Indonesia (Permenkes No. 24 Tahun 2022 tentang Rekam Medis) dan pedoman nasional penanggulangan Tuberkulosis, data rekam klinis pengobatan penyakit menular yang sedang atau telah berjalan di Fasilitas Pelayanan Kesehatan (Puskesmas) tetap diarsipkan secara anonim untuk kepentingan epidemiologi dan keselamatan kesehatan publik. Penghapusan akun ini akan mencabut seluruh akses login, menghapus kata sandi, token autentikasi, serta riwayat interaksi pribadi pada aplikasi mobile.
            </div>

            @if(session('success'))
                <div class="alert-success">
                    <strong>Berhasil!</strong> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert-danger">
                    <ul style="margin-left: 20px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('account-deletion.submit') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="identifier">NIK (16 Digit), Username, atau Nomor HP Terdaftar <span style="color: var(--danger)">*</span></label>
                    <input type="text" id="identifier" name="identifier" value="{{ old('identifier') }}" placeholder="Contoh: 3278012345678901 atau 081234567890" required>
                </div>

                <div class="form-group">
                    <label for="reason">Alasan Penghapusan Akun (Opsional)</label>
                    <textarea id="reason" name="reason" rows="3" placeholder="Tuliskan alasan Anda ingin menghapus akun TB Care...">{{ old('reason') }}</textarea>
                </div>

                <button type="submit" class="btn-submit" onclick="return confirm('Apakah Anda yakin ingin mengajukan penghapusan akun Anda secara permanen?');">
                    Kirim Permohonan Hapus Akun
                </button>
            </form>

            <div class="info-box" style="margin-top: 24px;">
                <strong>Saluran Bantuan Langsung:</strong><br>
                Anda juga dapat mengajukan permohonan langsung melalui WhatsApp Pengelola Resmi: <a href="https://wa.me/6282215161998" target="_blank" style="color: inherit; font-weight: 600;">+62 822-1516-1998</a> atau berkonsultasi dengan Petugas PJTB di Puskesmas pembina Anda.
            </div>
        </div>

        <div class="footer-links">
            <a href="{{ route('portal') }}">Beranda</a> &bull;
            <a href="{{ route('privacy-policy') }}">Kebijakan Privasi</a> &bull;
            <a href="{{ route('login') }}">Portal Web</a>
        </div>
    </main>
</body>

</html>
