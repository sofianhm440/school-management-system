@extends('public.layouts.app')

@section('title', 'Beranda - SD Cendekia Bangsa')

@section('content')

    {{-- HERO SECTION --}}
    <section class="hero reveal" style="background-image: url('{{  asset('images/hero-sekolah.jpg')  }}')">

        <div class="hero-container">

            <div class="hero-content">

                <div class="hero-entrance">
                    <span class="hero-label">
                        ✨ Selamat Datang di SD Cendekia Bangsa
                    </span>

                    <h1>
                        Tempat Terbaik untuk
                        <span>Tumbuh, Belajar,</span>
                        dan Berkarya.
                    </h1>
                </div>

                <p class="hero-entrance-delay">
                    Kami hadir untuk mendampingi setiap langkah anak
                    dalam menemukan potensi, mengembangkan kreativitas,
                    dan membangun karakter untuk masa depan.
                </p>

                <div class="hero-actions hero-entrance-delay">
                    <a href="{{  url('/profil')  }}" class="btn-primary">
                        Kenali Sekolah Kami
                    </a>

                    <a href="{{  url('/ppdb#ppdb-information')  }}" class="btn-secondary">
                        Pendaftaran Siswa
                    </a>
                </div>

            </div>

        </div>

    </section>


    {{-- SCHOOL INFORMATION MARQUEE --}}
    <section class="school-marquee reveal">

        <div class="marquee-track">

            {{-- GRUP PERTAMA --}}
            <div class="marquee-group">
                <div class="marquee-item"><span>📅</span> Tahun Ajaran 2026/2027</div>
                <div class="marquee-divider">✦</div>
                <div class="marquee-item"><span>🎓</span> Penerimaan Peserta Didik Baru</div>
                <div class="marquee-divider">✦</div>
                <div class="marquee-item"><span>📚</span> Pembelajaran Aktif dan Kreatif</div>
                <div class="marquee-divider">✦</div>
                <div class="marquee-item"><span>🏫</span> SD Cendekia Bangsa</div>
                <div class="marquee-divider">✦</div>
            </div>

            {{-- GRUP KEDUA (DUPLIKAT) --}}
            <div class="marquee-group" aria-hidden="true">
                <div class="marquee-item"><span>📅</span> Tahun Ajaran 2026/2027</div>
                <div class="marquee-divider">✦</div>
                <div class="marquee-item"><span>🎓</span> Penerimaan Peserta Didik Baru</div>
                <div class="marquee-divider">✦</div>
                <div class="marquee-item"><span>📚</span> Pembelajaran Aktif dan Kreatif</div>
                <div class="marquee-divider">✦</div>
                <div class="marquee-item"><span>🏫</span> SD Cendekia Bangsa</div>
                <div class="marquee-divider">✦</div>
            </div>

        </div>

    </section>


    {{-- PRINCIPAL SECTION --}}
    <section class="principal reveal">

        <div class="principal-decoration book-decoration">📚</div>
        <div class="principal-decoration plane-decoration">✈️</div>

        <div class="principal-container">

            <span class="section-label principal-label">
                Sambutan
            </span>

            <div class="principal-image">
                <img src="{{ asset('images/headmaster.jpg') }}" alt="Kepala Sekolah SD Cendekia Bangsa">
            </div>

            <div class="principal-content">

                <h2>Sambutan Kepala Sekolah</h2>

                <p>
                    Selamat datang di SD Cendekia Bangsa.
                    Kami berkomitmen menciptakan lingkungan
                    pendidikan yang menyenangkan, inspiratif,
                    dan mendukung setiap potensi peserta didik
                </p>

                <p>
                    Bersama tenaga pendidik yang berdedikasi,
                    kami berupaya membentuk generasi yang cerdas,
                    kreatif, mandiri, dan berkarakter
                </p>

                <div class="principal-name">
                    <h3>Sebastian Richter, Ph.D.</h3>
                    <span>Kepala Sekolah SD Cendekia Bangsa</span>
                </div>

            </div>

        </div>
    </section>

    {{-- ABOUT SECTION --}}
    <section class="about reveal">

        <div class="about-decoration">✿</div>

        <div class="about-container">

            <div class="about-heading">
                <span class="section-label">TENTANG KAMI</span>

                <h2>
                    Mengenal Lebih Dekat
                    <span>SD Cendekia Bangsa</span>
                </h2>

                <p>
                    SD Cendekia Bangsa merupakan lembaga pendidikan
                    yang berkomitmen menghadirkan pengalaman belajar
                    menyenangkan, kreatif, dan bermakna bagi setiap anak.
                </p>
            </div>

            <div class="about-features">

                <div class="about-card">
                    <div class="about-icon">📚</div>
                    <h3>Pendidikan Berkualitas</h3>
                    <p>
                        Pembelajaran yang dirancang untuk mengembangkan
                        pengetahuan, kreatifitas, dan potensi anak.
                    </p>
                </div>

                <div class="about-card">
                    <div class="about-icon">📚</div>
                    <h3>Guru Profesional</h3>
                    <p>
                        Didampingi tenaga pendidik yang berdedikasi
                        dan peduli terhadap perkembangan siswa.
                    </p>
                </div>

                <div class="about-card">
                    <div class="about-icon">🏫</div>
                    <h3>Lingkungan Nyaman</h3>
                    <p>
                        Lingkungan belajar yang aman, ramah,
                        dan mendukung tumbuh kembang anak.
                    </p>
                </div>

            </div>

        </div>

    </section>

    {{-- ACADEMIC PROGRAM SECTION --}}
    <section class="academic reveal">

        <div class="academic-container">

            {{-- SECTION INTRO --}}
            <div class="academic-heading">

                <span class="section-label">PROGRAM PEMBELAJARAN</span>

                <h2>
                    Setiap Anak Punya
                    <span>Cara untuk Bersinar.</span>
                </h2>

                <p>
                    Kami percaya bahwa setiap anak memiliki potensi unik.
                    Melalui pengalaman belajar yang menyenangkan,
                    kami membantu mereka tumbuh, bereksplorasi,
                    dan menemukan kemampuan terbaiknya.
                </p>

            </div>

            {{-- LEARNING JOURNEY --}}
            <div class="academic-journey">

                {{-- PROGRAM 01 --}}
                <div class="journey-item reveal reveal-delay-1">

                    <div class="journey-number">
                        <span>01</span>
                        <small>AKADEMIK</small>
                    </div>

                    <div class="journey-image">
                        <img src="{{ asset('images/bacabuku.jpg') }}" alt="Siswa belajar dan membaca bersama">
                    </div>

                    <div class="journey-content">
                        <span>01 / KNOWLEDGE</span>

                        <h3>Belajar dan Menjelajahi Dunia Pengetahuan</h3>

                        <p>
                            Mengembangkan kemampuan membaca, menulis,
                            berhitung, dan berpikir kritis melalui
                            pembelajaran yang aktif dan menyenangkan.
                        </p>
                    </div>

                </div>

                {{-- PROGRAM 02 --}}
                <div class="journey-item reveal reval-delay-2">

                    <div class="journey-number">
                        <span>02</span>
                        <small>KREATIVITAS</small>
                    </div>

                    <div class="journey-image">
                        <img src="{{ asset('images/seni.jpg') }}" alt="Siswa melakukan kegiatan seni dan kreativitas">
                    </div>

                    <div class="journey-content">
                        <span>02 / CREATIVITY</span>

                        <h3>Berkarya, Bereksplorasi, dan Berimajinasi</h3>

                        <p>
                            Memberikan ruang bagi anak untuk menggambar,
                            berkarya, bereksperimen, serta mengembangkan
                            minat dan bakat mereka.
                        </p>
                    </div>

                </div>

                {{-- PROGRAM 03 --}}
                <div class="journey-item reveal reveal-delay-3">

                    <div class="journey-number">
                        <span>03</span>
                        <small>KARAKTER</small>
                    </div>

                    <div class="journey-image">
                        <img src="{{ asset('images/kerjasama.jpg') }}" alt="Siswa bekerja sama dalam kegiatan kelompok">
                    </div>

                    <div class="journey-content">
                        <span>03 / CHARACTER</span>

                        <h3>Tumbuh Menjadi Pribadi yang Berkarakter</h3>

                        <p>
                            Membiasakan sikap disiplin, mandiri,
                            bertanggung jawab, saling menghargai,
                            dan peduli terhadap sesama.
                        </p>
                    </div>

                </div>

            </div>

            {{-- LEARNING HIGHLIGHT --}}
            <div class="academic-highlight">

                <div class="highlight-image">
                    <img src="{{ asset('images/pembelajaran.jpg') }}" alt="Suasana pembelajaran aktif siswa">
                </div>

                <div class="highlight-content">
                    <span>LEARNING EXPERIENCE</span>

                    <h3>
                        Belajar Bukan Sekadar Menghafal,
                        tetapi Juga Mengalami.
                    </h3>

                    <p>
                        Kami menciptakan pengalaman belajar yang
                        mendorong anak untuk bertanya, mencoba,
                        bekerja sama, dan berani menunjukkan
                        potensi terbaiknya.
                    </p>
                </div>

            </div>

        </div>

    </section>


    {{-- FACILITIES SECTION --}}
    <section class="facilities reveal">

        <div class="facilities-container">

            {{-- SECTION HEADING --}}
            <div class="facilities-heading">

                <span class="section-label">
                    FASILITAS SEKOLAH
                </span>

                <h2>
                    Ruang Belajar untuk
                    <span>Tumbuh dan Berkembang</span>
                </h2>

                <p>
                    Kami menyediakan lingkungan dan fasilitas
                    yang mendukung kegiatan belajar, kreativitas,
                    serta perkembangan setiap peserta didik.
                </p>

            </div>

            {{-- FACILITIES GALLERY --}}
            <div class="facilities-gallery">

                {{-- MAIN IMAGE --}}
                <div class="facility-main reveal reveal-delay-1">

                    <button type="button" class="facility-image-button" aria-label="Lihat foto ruang kelas">
                        <img src="{{ asset('images/ruang-kelas.jpg') }}" alt="Ruang kelas SD Cendekia Bangsa">
                    </button>

                    <div class="facility-caption">
                        <span>01 / RUANG BELAJAR</span>
                        <h3>Ruang Kelas Nyaman</h3>
                    </div>

                </div>

                {{-- SECONDARY IMAGES --}}
                <div class="facility-item reveal reveal-delay-2">

                    <button type="button" class="facility-image-button" aria-label="Lihat foto ruang perpustakaaan">
                        <img src="{{ asset('images/perpustakaan.jpg') }}" alt="Ruang Perpustakaan SD Cendekia Bangsa">
                    </button>

                    <div class="facility-caption">
                        <span>02 / LITERASI</span>
                        <h3>Perpustakaan</h3>
                    </div>

                </div>

                <div class="facility-item reveal reveal-delay-3">

                    <button type="button" class="facility-image-button" aria-label="Lihat foto laboratorium sekolah">
                        <img src="{{ asset('images/lab-komputer.jpg') }}" alt="Laboratorium Sekolah">
                    </button>

                    <div class="facility-caption">
                        <span>03 / TEKNOLOGI</span>
                        <h3>Laboratorium Komputer</h3>
                    </div>

                </div>

                <div class="facility-item reveal reveal-delay-2">

                    <button type="button" class="facility-image-button" aria-label="Lihat foto area bermain">
                        <img src="{{ asset('images/area-bermain.jfif') }}" alt="Area bermain dan olahraga sekolah">
                    </button>

                    <div class="facility-caption">
                        <span>04 / AKTIVITAS</span>
                        <h3>Area Bermain dan Olahraga</h3>
                    </div>
                </div>

                <div class="facility-item reval reveal-delay-3">

                    <button type="button" class="facility-image-button" aria-label="Lihat foto ruang seni">
                        <img src="{{ asset('images/ruang-seni.jpg') }}" alt="Ruang seni dan kreativitas SD Cendekia Bangsa">
                    </button>

                    <div class="facility-caption">
                        <span>05 / KREATIVITAS</span>
                        <h3>Ruang Seni & Kreativitas</h3>
                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- NEWS & ACTIVITIES SECTION -->
    <section class="news reveal">

        <div class="news-container">

            {{-- SECTION HEADING --}}
            <div class="news-heading">
                <div>
                    <span class="section-label">KABAR SEKOLAH</span>

                    <h2>
                        Cerita dan Momen
                        <span> dari Sekolah Kami.</span>
                    </h2>
                </div>

                <p>
                    Ikuti berbagai cerita, kegiatan, dan pencapaian
                    siswa yang menjadi bagian dari perjalanan
                    SD Cendekia Bangsa.
                </p>
            </div>

            {{-- NEWS CONTENT --}}
            <div class="news-layout">

                {{-- MAIN NEWS --}}
                <article class="news-main reveal reveal-delay-1">

                    <div class="news-main-image">
                        <img src="{{ asset('images/belajar.avif') }}" alt="Kegiatan belajar siswa SD Cendekia Bangsa">
                    </div>

                    <div class="news-main-content">
                        <div class="news-meta">
                            <span>KEGIATAN SEKOLAH</span>
                            <span>21 DESEMBER 2026</span>
                        </div>

                        <h3>
                            Belajar Bersama, Tumbuh Bersama:
                            Semangat Baru di Kelas Kami
                        </h3>

                        <p>
                            Suasana belajar yang aktif dan menyenangkan
                            menjadi bagian dari keseharian siswa dalam
                            mengeksplorasi pengetahuan dan pengalaman baru.
                        </p>

                        <a href="{{ url('/berita') }}" class="news-link">
                            Baca Selengkapnya
                            <span>↗</span>
                        </a>
                    </div>

                </article>

                {{-- SIDE NEWS --}}
                <div class="news-side">

                    <article class="news-item reveal reveal-delay-2">

                        <div class="news-item-image">
                            <img src="{{ asset('images/science.jpg') }}" alt="Siswa melakukan eksperimen sains">
                        </div>

                        <div class="news-item-content">
                            <div class="news-meta">
                                <span>SAINS</span>
                                <span>KEGIATAN SISWA</span>
                            </div>

                            <h3>
                                Mengenal Sains Melalui Eksperimen Seru
                            </h3>

                            <a href="{{ url('/berita') }}" class="news-link">
                                Baca Selengkapnya <span>↗</span>
                            </a>
                        </div>

                    </article>

                    <article class="news-item reveal reveal-delay-3">

                        <div class="news-item-image">
                            <img src="{{ asset('images/kreatif.webp') }}" alt="Kegiatan seni dan kreativitas siswa">
                        </div>

                        <div class="news-item-content">
                            <div class="news-meta">
                                <span>KREATIVITAS</span>
                                <span>KEGIATAN SISWA</span>
                            </div>

                            <h3>
                                Ruang Ekspresi untuk Ide dan Imajinasi Anak
                            </h3>

                            <a href="{{ url('/berita') }}" class="news-link">
                                Baca Selengkapnya <span>↗</span>
                            </a>
                        </div>

                    </article>

                </div>

            </div>

        </div>

    </section>

    {{-- GALLERY SECTION --}}
    <section class="gallery reveal">

        <div class="gallery-container">

            {{-- SECTION HEADING --}}
            <div class="gallery-heading">

                <span class="section-label">GALERI KEGIATAN</span>

                <h2>
                    Momen Berharga
                    <span>di SD Cendekia Bangsa</span>
                </h2>

                <p>
                    Lihat berbagai kegiatan seru, pembelajaran
                    menyenangkan, dan kreatifitas siswa-siswi kami.
                </p>

            </div>

            {{-- GALLERY GRID --}}
            <div class="gallery-grid">

                {{-- MAIN FOTO --}}
                <div class="gallery-item gallery-main reveal reveal-delay-1">

                    <button type="button" class="gallery-image-button" aria-label="Lihat foto kegiatan akademik"><img
                            src="{{  asset('images/gallery-aktif.jpeg')  }}"
                            alt="Siswa mengikuti belajar di kelas"></button>

                    <div class="gallery-caption">
                        <span>01 / AKADEMIK</span>
                        <h3>Semangat Belajar</h3>
                    </div>

                </div>

                {{-- SCIENCE PHOTO --}}
                <div class="gallery-item gallery-science reveal reveal-delay-2">

                    <button type="button" class="gallery-image-button" aria-label="Lihat foto kegiatan sains"><img
                            src="{{  asset('images/gallery-science.jpeg')  }}"
                            alt="Siswa melakukkan eksperimen sains"></button>

                    <div class="gallery-caption">
                        <span>02 / SAINS</span>
                        <h3>Eksperimen Seru</h3>
                    </div>

                </div>


                {{-- SPORTS PHOTO --}}
                <div class="gallery-item reveal reveal-delay-3">

                    <button type="button" class="gallery-image-button" aria-label="Lihat foto kegiatan olahraga"><img
                            src="{{  asset('images/gallery-olahraga.jpg')  }}"
                            alt="Siswa mengikuti kegiatan olahraga"></button>

                    <div class="gallery-caption">
                        <span>03 / OLAHRAGA</span>
                        <h3>Aktif dan Ceria</h3>
                    </div>

                </div>

                {{-- CREATIVE PHOTO --}}
                <div class="gallery-item reveal reveal-delay-2">

                    <button type="button" class="gallery-image-button" aria-label="Lihat foto kegiatan kreativitas"><img
                            src="{{  asset('images/gallery-seni.jpeg')  }}" alt="Siswa membuat karya seni"></button>

                    <div class="gallery-caption">
                        <span>04 / KREATIVITAS</span>
                        <h3>Ruang Berkreasi</h3>
                    </div>

                </div>

                {{-- VIEW ALL BUTTON --}}
                <div class="gallery-footer">
                    <a href="{{  url('/galeri')  }}" class="gallery-button">Lihat Semua Galeri <span>→</span></a>
                </div>

            </div>

        </div>

    </section>

    {{-- PPDB CTA SECTION --}}
    <section class="ppdb-cta reveal">
        <div class="ppdb-container">
            <div class="ppdb-content reveal">
                <span class="ppdb-label">PENERIMAAN PESERTA DIDIK BARU</span>

                <h2>
                    Awal Perjalanan Hebat
                    <span>Dimulai dari Sini.</span>
                </h2>

                <p>
                    Mari bergabung bersama SD Cendekia Bangsa.
                    Bersama kita tumbuh, belajar, dan menciptakan
                    masa depan yang penuh potensi.
                </p>

                <a href="{{ url('/ppdb') }}" class="ppdb-button">
                    Daftar Sekarang
                    <span>→</span>
                </a>
            </div>
        </div>
    </section>

    {{-- FACILITIES LIGHTBOX --}}
    <div class="facility-lightbox" id="facilityLightbox">

        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Tutup foto">
            &times;
        </button>

        <img src="" alt="Foto fasilitas sekolah" id="lightboxImage">

    </div>

    {{-- GALLERY LIGHTBOX --}}
    <div class="gallery-lightbox" id="galleryLightbox">
        <button type="button" class="gallery-lightbox-close" id="galleryLightboxClose" aria-label="Tutup foto">
            &times;
        </button>

        <img src="" alt="Foto kegiatan siswa" id="galleryLightboxImage">
    </div>

@endsection