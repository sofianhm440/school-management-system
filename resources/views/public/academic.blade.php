@extends('public.layouts.app')

@section('title', 'Akademik - SD Cendekia Bangsa')

@section('content')

    {{-- ACADEMIC HERO --}}
    <section class="academic-hero">

        <div class="academic-hero-container">

            <div class="academic-breadcrumb reveal">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span>Akademik</span>
            </div>

            <div class="academic-hero-content reveal reveal-delay-1">

                <span class="academic-label">
                    PROGRAM AKADEMIK
                </span>

                <h1>
                    Belajar Hari Ini,
                    <span>Membangun Masa Depan</span>
                </h1>

                <p>
                    Menghadirkan pengalaman belajar yang kreatif,
                    menyenangkan, dan bermakna untuk membantu
                    setiap siswa mengembangkan potensi terbaiknya.
                </p>

            </div>

        </div>

    </section>

    {{-- ACADEMIC PROGRAM --}}
    <section class="academic-program">

        <div class="academic-program-container">

            <div class="academic-program-heading reveal">
                <span>PROGRAM PEMBELAJARAN</span>

                <h2>
                    Pengalaman Belajar
                    <span>yang Bermakna</span>
                </h2>

                <p>
                    Kami merancang pembelajaran yang tidak hanya
                    berfokus pada pengetahuan, tetapi juga
                    pengembangan karakter dan kreativitas siswa.
                </p>
            </div>

            <div class="academic-program-grid">

                <div class="academic-program-card reveal reveal-delay-1">
                    <span class="academic-program-number">01</span>
                    <div class="academic-program-icon">✦</div>

                    <h3>Pembelajaran Akademik</h3>

                    <p>
                        Membangun kemampuan membaca, menulis,
                        berhitung, dan memahami ilmu pengetahuan
                        melalui pembelajaran yang interaktif.
                    </p>
                </div>

                <div class="academic-program-card reveal reveal-delay-2">
                    <span class="academic-program-number">02</span>
                    <div class="academic-program-icon">✧</div>

                    <h3>Pengembangan Karakter</h3>

                    <p>
                        Menanamkan nilai disiplin, tanggung jawab,
                        kejujuran, dan kepedulian dalam kehidupan
                        sehari-hari.
                    </p>
                </div>

                <div class="academic-program-card reveal reveal-delay-3">
                    <span class="academic-program-number">03</span>
                    <div class="academic-program-icon">♡</div>

                    <h3>Kreativitas dan Bakat</h3>

                    <p>
                        Memberikan ruang bagi siswa untuk
                        mengeksplorasi minat, kreativitas,
                        dan kemampuan diri.
                    </p>
                </div>

            </div>

        </div>

    </section>

    {{-- ACADEMIC METHOD --}}
    <section class="academic-method">

        <div class="academic-method-container">

            <div class="academic-method-content reveal">

                <span class="academic-method-label">
                    METODE PEMBELAJARAN
                </span>

                <h2>
                    Belajar dengan Cara
                    <span>yang Lebih Menyenangkan</span>
                </h2>

                <p>
                    Kami percaya bahwa setiap anak memiliki cara
                    belajar dan potensi yang berbeda. Karena itu,
                    pembelajaran dirancang agar siswa aktif,
                    percaya diri, dan berani mengeksplorasi hal baru.
                </p>

                <div class="academic-method-points">

                    <div class="academic-method-point reveal reveal-delay-1">
                        <span>01</span>
                        <div>
                            <h3>Aktif dan Interaktif</h3>
                            <p>
                                Mendorong siswa terlibat langsung
                                dalam proses pembelajaran.
                            </p>
                        </div>
                    </div>

                    <div class="academic-method-point reveal reveal-delay-2">
                        <span>02</span>
                        <div>
                            <h3>Berbasis Pengalaman</h3>
                            <p>
                                Menghubungkan materi dengan
                                pengalaman sehari-hari.
                            </p>
                        </div>
                    </div>

                    <div class="academic-method-point reveal reveal-delay-3">
                        <span>03</span>
                        <div>
                            <h3>Pengembangan Potensi</h3>
                            <p>
                                Memberikan kesempatan bagi setiap
                                anak untuk berkembang.
                            </p>
                        </div>
                    </div>

                </div>

            </div>

            <div class="academic-method-visual reveal">

                <div class="academic-method-image">
                    <img src="{{ asset('images/belajar-mengajar.jpeg') }}" alt="Suasana kegiatan belajar siswa">
                </div>

                <div class="academic-method-caption">
                    <span>LEARNING EXPERIENCE</span>
                    <strong>Belajar, Berkarya, dan Bertumbuh</strong>
                </div>

            </div>

        </div>

    </section>

    {{-- ACADEMIC DEVELOPMENT --}}
    <section class="academic-development">

        <div class="academic-development-container">

            <div class="academic-development-heading reveal">

                <span>BIDANG PENGEMBANGAN</span>

                <h2>
                    Mengembangkan Berbagai
                    <span>Potensi Anak</span>
                </h2>

                <p>
                    Pendidikan bukan hanya tentang memahami
                    pelajaran, tetapi juga membangun kemampuan,
                    kreativitas, dan karakter untuk kehidupan.
                </p>

            </div>

            <div class="academic-development-list">

                <div class="development-item reveal reveal-delay-1">
                    <span>01</span>
                    <div>
                        <h3>Literasi dan Bahasa</h3>
                        <p>
                            Mengembangkan kemampuan membaca,
                            menulis, berkomunikasi, dan memahami informasi.
                        </p>
                    </div>
                    <span class="development-arrow">↗</span>
                </div>

                <div class="development-item reveal reveal-delay-2">
                    <span>02</span>
                    <div>
                        <h3>Numerasi dan Logika</h3>
                        <p>
                            Melatih kemampuan berhitung,
                            berpikir logis, dan memecahkan masalah.
                        </p>
                    </div>
                    <span class="development-arrow">↗</span>
                </div>

                <div class="development-item reveal reveal-delay-1">
                    <span>03</span>
                    <div>
                        <h3>Sains dan Lingkungan</h3>
                        <p>
                            Mengenalkan fenomena alam serta
                            menumbuhkan rasa ingin tahu terhadap lingkungan.
                        </p>
                    </div>
                    <span class="development-arrow">↗</span>
                </div>

                <div class="development-item reveal reveal-delay-2">
                    <span>04</span>
                    <div>
                        <h3>Seni dan Kreativitas</h3>
                        <p>
                            Memberikan ruang untuk berekspresi,
                            berimajinasi, dan menghasilkan karya.
                        </p>
                    </div>
                    <span class="development-arrow">↗</span>
                </div>

                <div class="development-item reveal reveal-delay-1">
                    <span>05</span>
                    <div>
                        <h3>Karakter dan Sosial</h3>
                        <p>
                            Membiasakan sikap disiplin,
                            kerja sama, empati, dan tanggung jawab.
                        </p>
                    </div>
                    <span class="development-arrow">↗</span>
                </div>

                <div class="development-item reveal reveal-delay-2">
                    <span>06</span>
                    <div>
                        <h3>Olahraga dan Kesehatan</h3>
                        <p>
                            Membentuk kebiasaan hidup sehat,
                            aktif, dan menjaga kebugaran tubuh.
                        </p>
                    </div>
                    <span class="development-arrow">↗</span>
                </div>

            </div>

        </div>

    </section>

    {{-- ACADEMIC EXTRACURRICULAR --}}
    <section class="academic-extra">

        <div class="academic-extra-container">

            <div class="academic-extra-heading reveal">

                <div>
                    <span>KEGIATAN SISWA</span>

                    <h2>
                        Belajar dan Berkembang
                        <span>di Luar Kelas</span>
                    </h2>
                </div>

                <p>
                    Memberikan kesempatan kepada siswa untuk
                    mengeksplorasi minat, mengembangkan bakat,
                    dan membangun kepercayaan diri.
                </p>

            </div>

            <div class="academic-extra-grid">

                <div class="extra-card reveal reveal-delay-1">

                    <div class="extra-card-image">
                        <img src="{{ asset('images/kelas-seni.jpeg') }}" alt="Kegiatan seni dan kreativitas siswa">
                    </div>

                    <div class="extra-card-content">
                        <span>01 / KREATIVITAS</span>
                        <h3>Seni dan Menggambar</h3>
                        <p>
                            Mengembangkan imajinasi dan kreativitas
                            melalui berbagai aktivitas seni.
                        </p>
                    </div>

                </div>

                <div class="extra-card reveal reveal-delay-2">

                    <div class="extra-card-image">
                        <img src="{{ asset('images/spports.jpeg') }}" alt="Kegiatan olahraga siswa">
                    </div>

                    <div class="extra-card-content">
                        <span>02 / OLAHRAGA</span>
                        <h3>Olahraga dan Permainan</h3>
                        <p>
                            Membangun kebugaran, kerja sama,
                            dan semangat sportivitas.
                        </p>
                    </div>

                </div>

                <div class="extra-card reveal reveal-delay-3">

                    <div class="extra-card-image">
                        <img src="{{ asset('images/scout.jpeg') }}" alt="Kegiatan kepramukaan siswa">
                    </div>

                    <div class="extra-card-content">
                        <span>03 / KARAKTER</span>
                        <h3>Pramuka</h3>
                        <p>
                            Melatih kemandirian, kedisiplinan,
                            dan rasa tanggung jawab.
                        </p>
                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- ACADEMIC JOURNEY --}}
    <section class="academic-journey">

        <div class="academic-journey-container">

            <div class="academic-journey-heading reveal">
                <span>PERJALANAN PENDIDIKAN</span>

                <h2>
                    Enam Tahun untuk
                    <span>Tumbuh dan Berkembang</span>
                </h2>

                <p>
                    Setiap jenjang menjadi bagian dari perjalanan
                    siswa dalam membangun pengetahuan, karakter,
                    dan kemandirian.
                </p>
            </div>

            <div class="academic-journey-timeline">

                <div class="journey-item reveal reveal-delay-1">
                    <span class="journey-grade">KELAS 1</span>
                    <div class="journey-dot"></div>
                    <h3>Mengenal Dunia Belajar</h3>
                    <p>
                        Beradaptasi dengan lingkungan sekolah
                        dan membangun kebiasaan belajar.
                    </p>
                </div>

                <div class="journey-item reveal reveal-delay-2">
                    <span class="journey-grade">KELAS 2</span>
                    <div class="journey-dot"></div>
                    <h3>Membangun Dasar</h3>
                    <p>
                        Memperkuat kemampuan dasar literasi,
                        numerasi, dan komunikasi.
                    </p>
                </div>

                <div class="journey-item reveal reveal-delay-3">
                    <span class="journey-grade">KELAS 3</span>
                    <div class="journey-dot"></div>
                    <h3>Mulai Bereksplorasi</h3>
                    <p>
                        Mengembangkan rasa ingin tahu
                        dan keberanian mencoba hal baru.
                    </p>
                </div>

                <div class="journey-item reveal reveal-delay-1">
                    <span class="journey-grade">KELAS 4</span>
                    <div class="journey-dot"></div>
                    <h3>Mengembangkan Potensi</h3>
                    <p>
                        Melatih kreativitas, tanggung jawab,
                        dan kemampuan berpikir.
                    </p>
                </div>

                <div class="journey-item reveal reveal-delay-2">
                    <span class="journey-grade">KELAS 5</span>
                    <div class="journey-dot"></div>
                    <h3>Menjadi Lebih Mandiri</h3>
                    <p>
                        Meningkatkan kemandirian,
                        kolaborasi, dan kepercayaan diri.
                    </p>
                </div>

                <div class="journey-item reveal reveal-delay-3">
                    <span class="journey-grade">KELAS 6</span>
                    <div class="journey-dot"></div>
                    <h3>Siap Melangkah Maju</h3>
                    <p>
                        Mempersiapkan diri menuju jenjang
                        pendidikan berikutnya.
                    </p>
                </div>

            </div>

        </div>

    </section>

    {{-- ACADEMIC CTA --}}
    <section class="academic-cta">

        <div class="academic-cta-container reveal">

            <span class="academic-cta-label">
                WUJUDKAN MASA DEPAN CERAH
            </span>

            <h2>
                Setiap Anak Punya
                <span>Potensi untuk Bersinar</span>
            </h2>

            <p>
                Mari menjadi bagian dari perjalanan belajar
                yang menyenangkan dan penuh makna bersama
                SD Cendekia Bangsa.
            </p>

            <a href="{{ url('/ppdb') }}" class="academic-cta-button">
                Informasi Pendaftaran
                <span>→</span>
            </a>

        </div>

    </section>

@endsection