<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Homepage Sekolah' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
    .topbar {
        font-size: 0.9rem;
    }

    .topbar a {
        color: #ffffff;
        text-decoration: none;
    }

    .topbar i {
        margin-right: 4px;
    }

    /* Navbar putih utama */
    .navbar-main {
        font-size: 0.95rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .navbar-main .navbar-brand span {
        font-size: 1rem;
    }

    .navbar-main .nav-link {
        padding-left: 0.9rem;
        padding-right: 0.9rem;
        font-weight: 500;
    }

    .navbar-main .nav-link:hover,
    .navbar-main .nav-link:focus,
    .navbar-main .nav-link.active {
        color: #0d6efd;
    }

    .navbar-main .search-link i {
        font-size: 1.1rem;
    }

    /* Biar logo & teks rapi */
    .navbar-brand-logo {
        height: 42px;
        width: auto;
    }

        body {
            background: url('{{ asset('background.jpg') }}') center/cover no-repeat fixed;
            background-attachment: fixed;
        }

        /* Overlay gelap di seluruh halaman agar teks tidak hilang */
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.55);
            z-index: -1;
        }
        .hero {
            position: relative;
            
            min-height: 55vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            color: white;
            padding-bottom: 10px;
        }

        .hero > * {
            position: relative;
            z-index: 2;
        }

        .typing {
            margin-top: 40px;
            font-size: 2rem;
            font-weight: 700;
            border-right: 3px solid white;
            white-space: nowrap;
            overflow: hidden;
            width: 0;
            display: inline-block;
            animation: typing 4s steps(52) forwards, blink .8s infinite;
        }

        @keyframes typing {
            from { width: 0; }
            to { width: 52ch; }
        }

        @keyframes blink {
            0%, 100% { border-color: transparent; }
            50% { border-color: white; }
        }

        .hero-logo {
            width: 160px;
            filter: drop-shadow(0 0 5px black);
            margin-bottom: 15px;
        }

        .topbar.bg-primary,
        footer.bg-primary {
            background-color: #1f2937 !important;
            color: #e5e7eb !important;
}

    .btn-login {
        background-color: #2563eb !important;   /* Biru */
        border-color: #2563eb !important;
        color: #ffffff !important;
        border-radius: 999px;
        padding: 0.35rem 1.4rem;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(37, 99, 235, 0.35);
        transition: all 0.2s ease-in-out;
    }

    .btn-login:hover {
        background-color: #1d4ed8 !important;   /* Biru lebih tua saat hover */
        border-color: #1d4ed8 !important;
        transform: translateY(-1px);
    }

    </style>
</head>

<body>
    {{-- TOP BAR --}}
    <div class="topbar bg-primary text-white py-1">
        <div class="container d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center flex-wrap gap-3">
                <span>
                    <i class="bi bi-envelope"></i>
                    info@www.smasejahtera1depok.sch.id
                </span>
                <span>
                    <i class="bi bi-telephone"></i>
                    (021) 7520622
                </span>
            </div>

            <div id="topbar-clock" class="fw-semibold">
                <!-- Jam & tanggal akan diisi oleh JavaScript -->
            </div>
        </div>
    </div>

    {{-- NAVBAR UTAMA --}}
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm navbar-main">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="/">
                {{-- ganti nama file logo sesuai yang ada di public/ --}}
                <img src="{{ asset('logonavbar.png') }}" alt="Logo SMKN 7 Jakarta"
                     class="navbar-brand-logo me-2">
                <span class="fw-bold">SMA SEJAHTERA 1 DEPOK</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
                    aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav ms-auto align-items-lg-center">
    <li class="nav-item">
        <a class="nav-link @if(request()->routeIs('home')) active @endif"
           href="{{ route('home') }}">Beranda</a>
    </li>
    <li class="nav-item">
        <a class="nav-link @if(request()->routeIs('biodata')) active @endif"
           href="{{ route('biodata') }}">Biodata</a>
    </li>
    <li class="nav-item">
        <a class="nav-link @if(request()->routeIs('sejarah')) active @endif"
           href="{{ route('sejarah') }}">Sejarah</a>
    </li>
    <li class="nav-item">
        <a class="nav-link @if(request()->routeIs('contact')) active @endif"
           href="{{ route('contact') }}">Kontak</a>
    </li>

    <li class="nav-item ms-lg-3">
        <a href="{{ route('login') }}" class="btn btn-sm btn-login">Login</a>
    </li>
</ul>


            </div>
        </div>
    </nav>

    {{-- HERO --}}
    <section class="hero">
        <img src="{{ asset('sekolah.png') }}" class="hero-logo" alt="Logo Sekolah">
        <div class="typing">Selamat Datang di Website Resmi SMA Sejahtera 1 Depok</div>
    </section>

    {{-- KONTEN --}}
    <main class="bg-transparent mt-n5">
        {{ $slot }}
    </main>

    <footer class="bg-primary text-light text-center py-3 mt-5">
        <small>© {{ date('Y') }} SMA Sejahtera 1 Depok — Semua Hak Dilindungi</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function updateTopbarClock() {
        const hari = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];

        const now = new Date();
        const h = hari[now.getDay()];
        const d = String(now.getDate()).padStart(2, '0');
        const m = bulan[now.getMonth()];
        const y = now.getFullYear();

        let jam = now.getHours();
        const menit = String(now.getMinutes()).padStart(2, '0');
        const detik = String(now.getSeconds()).padStart(2, '0');

        let ampm = 'AM';
        if (jam >= 12) {
            ampm = 'PM';
            if (jam > 12) jam -= 12;
        }
        if (jam === 0) jam = 12;

        const waktu = `${jam}:${menit}:${detik} ${ampm}`;
        const teks = `${h}, ${d} ${m} ${y} - ${waktu}`;

        const el = document.getElementById('topbar-clock');
        if (el) el.textContent = teks;
    }

    updateTopbarClock();
    setInterval(updateTopbarClock, 1000);
</script>
</body>
</html>
