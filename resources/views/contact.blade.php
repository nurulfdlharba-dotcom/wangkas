<x-layouts.homepage title="Kontak Sekolah">

    <style>
        .contact-card {
            border-radius: 18px;
            padding: 24px;
            background: #ffffff;
            transition: all .25s ease;
            text-align: center;
            border: none;
        }

        .contact-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.18);
        }

        .contact-icon {
            font-size: 2.2rem;
            margin-bottom: .75rem;
        }

        .map-container iframe {
            border-radius: 18px;
        }
    </style>

    <div class="container py-5">

        {{-- Heading --}}
        <div class="text-center mb-4">
            <h2 class="fw-bold text-white mb-2">Kontak & Lokasi Sekolah</h2>
            <p class="text-light mb-0">
                Hubungi kami melalui informasi berikut atau kunjungi langsung lokasi sekolah.
            </p>
        </div>

        {{-- Kartu Kontak --}}
        <div class="row g-4 mb-5">

            {{-- Alamat --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card h-100">
                    <i class="bi bi-geo-alt-fill contact-icon text-primary"></i>
                    <h5 class="fw-bold">Alamat</h5>
                    <p class="mb-0">
                        Jl. Anyelir Raya No. 68, Depok Jaya Kec. Pancoran Mas<br>
                        Kota Depok
                    </p>
                </div>
            </div>

            {{-- Telepon --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card h-100">
                    <i class="bi bi-telephone-fill contact-icon text-primary"></i>
                    <h5 class="fw-bold">Telepon</h5>
                    <p class="mb-0">(021)-7520622</p>
                </div>
            </div>

            {{-- Email --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card h-100">
                    <i class="bi bi-envelope-fill contact-icon text-primary"></i>
                    <h5 class="fw-bold">Email</h5>
                    <p class="mb-0">
                        <a href="mailto:smanegeri9kotabogor.sch.id" class="text-decoration-none">
                            smasejahtera1depok.sch.id
                        </a>
                    </p>
                </div>
            </div>

            {{-- Website --}}
            <div class="col-md-6 col-lg-3">
                <div class="card shadow contact-card h-100">
                    <i class="bi bi-globe2 contact-icon text-primary"></i>
                    <h5 class="fw-bold">Website</h5>
                    <p class="mb-0">
                        <a href="#" class="text-decoration-none">
                            www.smasejahtera1depok.sch.id
                        </a>
                    </p>
                </div>
            </div>
        </div>

              {{-- Google Maps --}}
        <div class="mt-3">
            <h3 class="text-center fw-bold mb-3 text-white">Lokasi Sekolah</h3>

            <div class="map-container shadow rounded-4" style="overflow:hidden; height:400px;">
                <iframe
                    width="100%"
                    height="100%"
                    frameborder="0"
                    style="border:0;"
                    allowfullscreen
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3965.0090552918805!2d106.81548219999999!3d-6.3928324!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69eaec2b97fb5d%3A0xe212da657174879a!2sSMA%20Sejahtera%201%20Depok!5e0!3m2!1sid!2sid!4v1765277773305!5m2!1sid!2sid">
                </iframe>
            </div>
        </div>

    </div>

</x-layouts.homepage>