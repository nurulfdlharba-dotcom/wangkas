<x-layouts.homepage title="Biodata Sekolah">

    <style>
        .bio-section-title {
            font-weight: 700;
            letter-spacing: .04em;
        }

        .bio-lead {
            font-size: 0.98rem;
        }

        .bio-card {
            transition: all 0.25s ease;
            border-radius: 16px;
            border: none;
        }

        .bio-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.16);
        }

        .bio-badge {
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .06em;
        }
    </style>

    <div class="container py-5">

        {{-- Heading --}}
        <div class="row align-items-start mb-4 g-4">
            <div class="col-lg-6">
                <span class="badge bg-primary-subtle text-primary bio-badge mb-2">
                    Profil Singkat
                </span>
                <h2 class="bio-section-title text-white mb-3">
                    Biodata SMA Sejahtera 1 Depok
                </h2>
                <p class="text-light bio-lead">
                    Berikut adalah informasi umum mengenai identitas sekolah, mulai dari nama resmi,
                    NPSN, status kepemilikan, hingga alamat lengkap dan data pendukung lainnya.
                </p>
            </div>

            <div class="col-lg-6">
                <div class="card bio-card shadow">
                    <div class="card-body">
                        <h5 class="fw-semibold mb-3">Identitas Utama</h5>
                        <div class="row gy-2">
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Nama Sekolah</small>
                                <span class="fw-semibold">SMA Sejahtera 1 Depok</span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block">NPSN</small>
                                <span class="fw-semibold">20229175</span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Status</small>
                                <span class="fw-semibold">Swasta</span>
                            </div>
                            <div class="col-sm-6">
                                <small class="text-muted d-block">Jenjang</small>
                                <span class="fw-semibold">SMA</span>
                            </div>
                            <div class="col-12 mt-2">
                                <small class="text-muted d-block">Alamat</small>
                                <span class="fw-semibold">
                                    Jl. Anyelir Raya No. 68, Depok Jaya, Kec. Pancoran Mas, Kota Depok
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grid info lainnya --}}
        <div class="row g-4">

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3 h-100">
                    <h5 class="fw-semibold mb-2">Kepala Sekolah</h5>
                    <p class="mb-0">Handoko Budi Setiawan, S.Pd.</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3 h-100">
                    <h5 class="fw-semibold mb-2">Akreditasi</h5>
                    <p class="mb-0">A (Unggul)</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3 h-100">
                    <h5 class="fw-semibold mb-2">Kurikulum</h5>
                    <p class="mb-0">Kurikulum Merdeka</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3 h-100">
                    <h5 class="fw-semibold mb-2">Perminatan</h5>
                    <p class="mb-0">IPA dan IPS</p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3 h-100">
                    <h5 class="fw-semibold mb-2">Ilmu Pengetahuan Alam (IPA)</h5>
                    <p class="mb-0">
                        Fokus pada mata pelajaran sains (Matematika, Fisika, Kimia, Biologi) 
                        untuk persiapan kuliah di bidang sains, teknik, kedokteran, dll.
                    </p>
                </div>
            </div>

            <div class="col-md-6 col-lg-4">
                <div class="card shadow bio-card p-3 h-100">
                    <h5 class="fw-semibold mb-2">Ilmu Pengetahuan Sosial (IPS)</h5>
                    <p class="mb-0">
                    Fokus pada mata pelajaran sosial (Sejarah, Geografi, Ekonomi, Sosiologi) 
                    untuk persiapan kuliah di bidang sosial, hukum, manajemen, dll.    
                </div>
            </div>

        </div>

    </div>

</x-layouts.homepage>
