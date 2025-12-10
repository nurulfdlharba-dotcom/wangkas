<x-layouts.homepage title="Sejarah Sekolah">

    <style>
        .history-card,
        .visi-misi-card {
            border-radius: 18px;
            padding: 26px;
            background: #ffffff;
            border: none;
            transition: all .25s ease;
        }

        .history-card:hover,
        .visi-misi-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.18);
        }

        .history-title,
        .visi-misi-title {
            font-weight: 700;
        }

        .history-text {
            text-align: justify;
            font-size: 0.97rem;
        }

        .visi-misi-list li {
            margin-bottom: .4rem;
        }
    </style>

    <div class="container py-5">

        {{-- Sejarah --}}
        <div class="row justify-content-center mb-4">
            <div class="col-lg-10">
                <div class="card history-card shadow">
                    <h2 class="history-title mb-3 text-center">
                        Sejarah SMA Sejahtera 1 Depok
                    </h2>

                    <p class="history-text">
                       SMA Sejahtera 1 Depok adalah sekolah menengah atas swasta yang berdiri sejak <strong>tahun 1981. </strong>
                       Pada awal pendiriannya, kegiatan belajar mengajar masih menumpang di <strong>SMA Negeri 1 Depok</strong> hingga 
                       tahun 1984, sebelum akhirnya menempati gedung milik sendiri pada <strong>tahun 1985</strong> di Jalan Anyelir Raya No. 68, 
                       Kota Depok, Jawa Barat. Sekolah ini berdiri di atas lahan seluas 2.953 m² dengan sertifikat hak milik dan 
                       dikelilingi pagar sepanjang 250 meter. Fasilitas bangunan terdiri dari gedung tiga lantai seluas 2.041 m² 
                       serta gedung tiga lantai tambahan seluas 405 m². Saat ini, SMA Sejahtera 1 Depok menampung <strong>1.008 siswa</strong> yang 
                       terbagi ke dalam 30 kelas, dengan komitmen untuk terus menyediakan lingkungan belajar yang nyaman dan berkualitas.
                    </p>
                </div>
            </div>
        </div>

        {{-- Visi & Misi --}}
        <div class="row justify-content-center g-4">

            {{-- Visi --}}
            <div class="col-lg-5">
                <div class="card visi-misi-card shadow h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Visi SMA Sejahtera 1 Depok</h2>
                    <p class="history-text mb-0 text-center">
                        “Menjadi sekolah unggul yang berkarakter, berprestasi, dan berwawasan global serta 
                        mampu menghasilkan generasi berintegritas dan siap menghadapi perkembangan zaman.”
                    </p>
                </div>
            </div>

            {{-- Misi --}}
            <div class="col-lg-5">
                <div class="card visi-misi-card shadow h-100">
                    <h2 class="visi-misi-title mb-3 text-center">Misi SMA Sejahtera 1 Depok</h2>
                    <ul class="visi-misi-list history-text mb-0">
                        <li>Menyelenggarakan pendidikan yang berkualitas untuk mengembangkan potensi akademik maupun nonakademik siswa.</li>
                        <li>Membentuk karakter siswa yang berakhlak mulia, disiplin, bertanggung jawab, dan memiliki kepedulian sosial.</li>
                        <li>Mengintegrasikan teknologi dalam proses pembelajaran guna meningkatkan kompetensi peserta didik di era digital.</li>
                        <li>Menciptakan lingkungan sekolah yang aman, nyaman, dan kondusif bagi kegiatan belajar mengajar.</li>
                        <li>Mengembangkan budaya prestasi melalui kegiatan intra dan ekstrakurikuler yang terarah dan berkelanjutan.</li>
                        <li>Menjalin kemitraan dengan masyarakat, dunia usaha, dan institusi pendidikan untuk memperluas wawasan dan pengalaman siswa.</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>

</x-layouts.homepage>
