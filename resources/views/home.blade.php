<x-layouts.homepage title="Beranda Sekolah">

    <style>
        .section-title {
            font-weight: 700;
            letter-spacing: .04em;
        }

        .info-card {
            border-radius: 16px;
            transition: all .25s ease;
            border: none;
        }

        .info-card .card-icon {
            font-size: 2.4rem;
            margin-bottom: .75rem;
        }

        .info-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.18);
        }

        .info-card .btn {
            border-radius: 999px;
            padding-inline: 1.5rem;
        }
    </style>

    <div class="container py-5">

        {{-- Judul --}}
        <div class="text-center mb-5">
            <h2 class="section-title text-white mb-2">
                Informasi Sekolah
            </h2>
            <p class="mb-0 text-white">
                Kenali profil, sejarah, dan kontak resmi sekolah melalui menu di bawah ini.
            </p>
        </div>

        {{-- 3 Kartu utama --}}
        <div class="row row-cols-1 row-cols-md-3 g-4">

            {{-- Biodata --}}
            <div class="col">
                <div class="card info-card h-100 shadow">
                    <div class="card-body text-center py-4">
                        <div class="card-icon text-primary">
                            <i class="bi bi-mortarboard-fill"></i>
                        </div>
                        <h4 class="fw-semibold mb-2">Biodata</h4>
                        <p class="text-muted mb-4">
                            Informasi lengkap mengenai profil dan identitas sekolah.
                        </p>
                        <a href="{{ route('biodata') }}" class="btn btn-primary">
                            Lihat Biodata
                        </a>
                    </div>
                </div>
            </div>

            {{-- Sejarah --}}
            <div class="col">
                <div class="card info-card h-100 shadow">
                    <div class="card-body text-center py-4">
                        <div class="card-icon text-primary">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <h4 class="fw-semibold mb-2">Sejarah</h4>
                        <p class="text-muted mb-4">
                            Perjalanan berdirinya sekolah dari masa ke masa hingga sekarang.
                        </p>
                        <a href="{{ route('sejarah') }}" class="btn btn-primary">
                            Lihat Sejarah
                        </a>
                    </div>
                </div>
            </div>

            {{-- Kontak --}}
            <div class="col">
                <div class="card info-card h-100 shadow">
                    <div class="card-body text-center py-4">
                        <div class="card-icon text-primary">
                            <i class="bi bi-telephone-forward-fill"></i>
                        </div>
                        <h4 class="fw-semibold mb-2">Kontak</h4>
                        <p class="text-muted mb-4">
                            Alamat, nomor telepon, dan email resmi sekolah.
                        </p>
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            Hubungi Kami
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

</x-layouts.homepage>
