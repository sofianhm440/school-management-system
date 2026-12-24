@extends('public.layouts.app')

@section('title', 'Profil Sekolah - SD Cendekia Bangsa')

@section('content')

    <section class="profile-hero">
        <div class="profile-hero-container">

            <div class="profile-hero-decoration">
                <span class="decoration-circle circle-one"></span>
                <span class="decoration-circle circle-two"></span>
                <span class="decoration-circle circle-three"></span>

                <span class="decoration-dot dot-one"></span>
                <span class="decoration-dot dot-two"></span>
                <span class="decoration-dot dot-three"></span>
                <span class="decoration-dot dot-four"></span>
                <span class="decoration-dot dot-five"></span>

                <span class="decoration-star star-one">✦</span>
                <span class="decoration-star star-two">✧</span>
                <span class="decoration-star star-three">✦</span>
            </div>

            <div class="profile-breadcrumb reveal">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <span>Profil Sekolah</span>
            </div>

            <div class="profile-hero-content reveal reveal-delay-1">
                <span class="profile-label">
                    TENTANG SEKOLAH KAMI
                </span>

                <h1>
                    Mengenal Lebih Dekat
                    <span>SD Cendekia Bangsa</span>
                </h1>

                <p>
                    Mengenal perjalanan, nilai, dan komitmen kami
                    dalam menciptakan lingkungan pendidikan yang
                    menyenangkan untuk tumbuh dan berkembang.
                </p>
            </div>

        </div>
    </section>



    <section class="profile-intro">
        <div class="profile-intro-container">

            {{-- KOLOM KIRI: FOTO --}}
            <div class="profile-intro-visual reveal">
                <div class="profile-intro-image">
                    <img src="{{ asset('images/intro.jpeg') }}" alt="Aktivitas belajar siswa SD Cendekia Bangsa">
                </div>

                <div class="profile-intro-year">
                    <span>Perjalanan Pendidikan</span>
                    <strong>Sejak 2009</strong>
                </div>
            </div>

            {{-- KOLOM KANAN: KONTEN --}}
            <div class="profile-intro-content reveal">

                <span class="profile-intro-label">
                    SEKILAS SEKOLAH
                </span>

                <h2>
                    Tempat Terbaik untuk
                    <span>Tumbuh dan Berkembang</span>
                </h2>

                <p>
                    SD Cendekia Bangsa merupakan lembaga pendidikan
                    dasar yang berkomitmen menciptakan lingkungan
                    belajar yang aman, nyaman, dan menyenangkan.
                </p>

                <p>
                    Kami percaya bahwa setiap anak memiliki potensi
                    unik yang perlu dikembangkan melalui pembelajaran
                    kreatif, pembentukan karakter, dan pengalaman
                    belajar yang bermakna.
                </p>

            </div>

        </div>

        {{-- HIGHLIGHT SEKOLAH --}}
        <div class="profile-intro-highlights reveal">

            <div class="profile-highlight reveal reveal-delay-1">
                <span>01</span>
                <div>
                    <h3>Pembelajaran Kreatif</h3>
                    <p>Belajar melalui pengalaman yang aktif dan menyenangkan.</p>
                </div>
            </div>

            <div class="profile-highlight  reveal reveal-delay-2">
                <span>02</span>
                <div>
                    <h3>Pendidikan Karakter</h3>
                    <p>Membangun sikap positif, mandiri, dan bertanggung jawab.</p>
                </div>
            </div>

            <div class="profile-highlight  reveal reveal-delay-3">
                <span>03</span>
                <div>
                    <h3>Lingkungan Positif</h3>
                    <p>Menciptakan ruang belajar yang aman dan mendukung.</p>
                </div>
            </div>

        </div>
    </section>


    <section class="profile-vision">

        <div class="profile-vision-container">

            <div class="profile-vision-heading reveal">
                <span>ARAH DAN TUJUAN KAMI</span>
                <h2>
                    Membangun Masa Depan
                    <span>Melalui Pendidikan</span>
                </h2>
                <p>
                    Setiap langkah pendidikan kami berlandaskan
                    tujuan untuk membantu anak tumbuh menjadi
                    pribadi yang berkarakter dan berprestasi.
                </p>
            </div>

            {{-- VISI --}}
            <div class="profile-vision-main reveal">
                <span class="vision-label">VISI KAMI</span>

                <h3>
                    Menjadi sekolah dasar yang unggul dalam
                    membentuk generasi cerdas, berkarakter,
                    kreatif, dan berdaya saing.
                </h3>
            </div>

            {{-- MISI --}}
            <div class="profile-mission">
                <div class="profile-mission-card reveal reveal-delay-1">
                    <span>01</span>
                    <h3>Pembelajaran Berkualitas</h3>
                    <p>
                        Menyelenggarakan pembelajaran yang aktif,
                        kreatif, dan menyenangkan.
                    </p>
                </div>

                <div class="profile-mission-card reveal reveal-delay-2">
                    <span>02</span>
                    <h3>Pembentukan Karakter</h3>
                    <p>
                        Menanamkan nilai disiplin, tanggung jawab,
                        kejujuran, dan kepedulian.
                    </p>
                </div>

                <div class="profile-mission-card reveal reveal-delay-3">
                    <span>03</span>
                    <h3>Pengembangan Potensi</h3>
                    <p>
                        Mendukung bakat dan kemampuan setiap
                        peserta didik secara optimal.
                    </p>
                </div>
            </div>

        </div>

    </section>

    {{-- SEJARAH SEKOLAH --}}
    <section class="profile-history">

        <div class="profile-history-container">

            <div class="profile-history-content reveal">

                <span class="profile-history-label">
                    PERJALANAN KAMI
                </span>

                <h2>
                    Setiap Perjalanan
                    <span>Memiliki Cerita</span>
                </h2>

                <p>
                    Perjalanan SD Cendekia Bangsa dimulai sejak tahun
                    2009 dengan semangat untuk menghadirkan pendidikan
                    dasar yang berkualitas bagi anak-anak.
                </p>

                <p>
                    Seiring berjalannya waktu, kami terus berupaya
                    mengembangkan lingkungan belajar yang positif,
                    menghadirkan pembelajaran kreatif, serta mendukung
                    setiap peserta didik untuk menemukan potensinya.
                </p>

            </div>

            <div class="profile-history-visual reveal">
                <img src="{{ asset('images/sejarah.jpeg') }}" alt="Suasana lingkungan SD Cendekia Bangsa">
            </div>

        </div>

    </section>

    {{-- SEJARAH SEKOLAH --}}
    <section class="profile-history">

        <div class="profile-history-container">

            <div class="profile-history-heading reveal">
                <span>OUR JOURNEY</span>

                <h2>
                    Sebuah Perjalanan
                    <span>Menuju Masa Depan</span>
                </h2>

                <p>
                    Sejak awal berdiri, kami terus bertumbuh
                    dalam menghadirkan pendidikan yang bermakna
                    bagi setiap generasi.
                </p>
            </div>

            <div class="profile-history-timeline">

                <div class="history-timeline-item reveal">
                    <span class="history-timeline-year">2009</span>
                    <h3>Awal Perjalanan</h3>
                    <p>
                        Memulai langkah dalam menghadirkan
                        pendidikan dasar yang berkualitas.
                    </p>
                </div>

                <div class="history-timeline-item reveal reveal-delay-1">
                    <span class="history-timeline-year">Berkembang</span>
                    <h3>Membangun Kualitas</h3>
                    <p>
                        Mengembangkan pembelajaran kreatif
                        dan pendidikan karakter.
                    </p>
                </div>

                <div class="history-timeline-item reveal reveal-delay-2">
                    <span class="history-timeline-year">Masa Kini</span>
                    <h3>Terus Bertumbuh</h3>
                    <p>
                        Mempersiapkan generasi cerdas,
                        kreatif, dan berkarakter.
                    </p>
                </div>

            </div>

        </div>

    </section>

    {{-- KEUNGGULAN SEKOLAH --}}
    <section class="profile-advantages">

        <div class="profile-advantages-container">

            <div class="profile-advantages-heading reveal">
                <span>MENGAPA MEMILIH KAMI?</span>

                <h2>
                    Pendidikan Terbaik untuk
                    <span>Masa Depan Anak</span>
                </h2>

                <p>
                    Kami menghadirkan lingkungan pendidikan yang
                    mendukung setiap anak untuk belajar, berkembang,
                    dan meraih potensi terbaiknya.
                </p>
            </div>

            <div class="profile-advantages-grid">

                <div class="advantage-card reveal reveal-delay-1">
                    <span class="advantage-number">01</span>
                    <div class="advantage-icon">✦</div>
                    <h3>Guru Profesional</h3>
                    <p>
                        Didampingi tenaga pendidik yang peduli
                        dan mendukung perkembangan setiap siswa.
                    </p>
                </div>

                <div class="advantage-card reveal reveal-delay-2">
                    <span class="advantage-number">02</span>
                    <div class="advantage-icon">✧</div>
                    <h3>Pembelajaran Kreatif</h3>
                    <p>
                        Menghadirkan pengalaman belajar yang aktif,
                        interaktif, dan menyenangkan.
                    </p>
                </div>

                <div class="advantage-card reveal reveal-delay-3">
                    <span class="advantage-number">03</span>
                    <div class="advantage-icon">♡</div>
                    <h3>Lingkungan Positif</h3>
                    <p>
                        Menciptakan suasana sekolah yang aman,
                        nyaman, dan mendukung tumbuh kembang anak.
                    </p>
                </div>

            </div>

        </div>

    </section>

    {{-- PROFILE CTA --}}
    <section class="profile-cta">

        <div class="profile-cta-container reveal">

            <span class="profile-cta-label">
                LANGKAH MENUJU MASA DEPAN
            </span>

            <h2>
                Mari Tumbuh dan
                <span>Berkembang Bersama Kami</span>
            </h2>

            <p>
                Berikan pengalaman pendidikan yang bermakna
                untuk membantu putra-putri Anda meraih
                potensi terbaiknya.
            </p>

            <a href="{{ url('/ppdb') }}" class="profile-cta-button">
                Informasi Pendaftaran
                <span>→</span>
            </a>

        </div>

    </section>

@endsection