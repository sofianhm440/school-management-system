@extends('public.layouts.app')

@section('title', 'Detail Berita - SD Cendekia Bangsa')

@section('content')

    {{-- NEWS DETAIL HERO --}}
    <section class="news-detail-hero">

        <div class="news-detail-container">

            <div class="news-detail-breadcrumb">
                <a href="{{ url('/') }}">Beranda</a>
                <span>/</span>
                <a href="{{ url('/berita') }}">Berita</a>
                <span>/</span>
                <span>Detail Berita</span>
            </div>

            <div class="news-detail-heading reveal">

                <span class="news-detail-category">
                    KEGIATAN SEKOLAH
                </span>

                <h1>
                    Kegiatan Belajar yang Kreatif
                    dan Menyenangkan bagi Siswa
                </h1>

                <p>
                    Menghadirkan pengalaman belajar yang aktif,
                    interaktif, dan penuh kreativitas bagi
                    seluruh peserta didik.
                </p>

                <div class="news-detail-meta">
                    <span>SD Cendekia Bangsa</span>
                    <span class="news-meta-divider">•</span>
                    <span>Berita Sekolah</span>
                </div>

            </div>

        </div>

    </section>

    {{-- NEWS DETAIL IMAGE --}}
    <section class="news-detail-cover">
        <div class="news-detail-cover-container reveal">
            <img src="{{ asset('images/news-detail-1.jpeg') }}" alt="Siswa mengikuti kegiatan belajar">
        </div>
    </section>

    {{-- NEWS DETAIL CONTENT --}}
    <section class="news-detail-content">
        <div class="news-detail-content-container">

            <article class="news-detail-article reveal">

                <p class="news-detail-intro">
                    Proses belajar yang menyenangkan dapat membantu
                    siswa lebih aktif, kreatif, dan berani mencoba
                    hal-hal baru.
                </p>

                <p>
                    SD Cendekia Bangsa terus menghadirkan pengalaman
                    belajar yang menarik melalui berbagai kegiatan
                    di dalam maupun di luar kelas. Siswa tidak hanya
                    belajar melalui buku, tetapi juga diajak untuk
                    bereksplorasi dan berkolaborasi.
                </p>

                <h2>Belajar Aktif dan Penuh Kreativitas</h2>

                <p>
                    Melalui kegiatan kelompok, praktik sederhana,
                    dan proyek kreatif, siswa mendapatkan kesempatan
                    untuk menyampaikan ide serta mengembangkan
                    kemampuan berpikir mereka.
                </p>

                <p>
                    Suasana belajar yang interaktif juga mendorong
                    siswa untuk saling membantu, menghargai pendapat,
                    dan membangun rasa percaya diri.
                </p>

                <h2>Menciptakan Pengalaman Belajar Bermakna</h2>

                <p>
                    Setiap kegiatan menjadi bagian dari perjalanan
                    siswa untuk tumbuh, mengenali potensi diri,
                    dan memperoleh pengalaman baru yang bermanfaat.
                </p>

            </article>

            <div class="news-detail-back">
                <a href="{{ url('/berita') }}">
                    <span>←</span>
                    Kembali ke Semua Berita
                </a>
            </div>

        </div>
    </section>

    {{-- RELATED NEWS --}}
    <section class="related-news">
        <div class="related-news-container">

            <div class="related-news-heading reveal">
                <div>
                    <span>JANGAN LEWATKAN</span>
                    <h2>Berita <span>Lainnya</span></h2>
                </div>
                <a href="{{ url('/berita') }}">Lihat Semua Berita →</a>
            </div>

            <div class="related-news-grid">

                <article class="related-news-card reveal reveal-delay-1">
                    <div class="related-news-image">
                        <img src="{{ asset('images/news-1.jpeg') }}" alt="Kegiatan belajar siswa">
                    </div>
                    <div class="related-news-info">
                        <span>KEGIATAN SEKOLAH</span>
                        <h3>Kegiatan Belajar yang Kreatif dan Menyenangkan</h3>
                        <a href="{{ url('/berita/detail') }}">Baca Selengkapnya →</a>
                    </div>
                </article>

                <article class="related-news-card reveal reveal-delay-2">
                    <div class="related-news-image">
                        <img src="{{ asset('images/news-2.jpeg') }}" alt="Prestasi siswa">
                    </div>
                    <div class="related-news-info">
                        <span>PRESTASI</span>
                        <h3>Apresiasi atas Prestasi dan Bakat Siswa</h3>
                        <a href="{{ url('/berita/detail') }}">Baca Selengkapnya →</a>
                    </div>
                </article>

                <article class="related-news-card reveal reveal-delay-3">
                    <div class="related-news-image">
                        <img src="{{ asset('images/news-3.jpeg') }}" alt="Kegiatan sains siswa">
                    </div>
                    <div class="related-news-info">
                        <span>AKADEMIK</span>
                        <h3>Mengembangkan Rasa Ingin Tahu Melalui Sains</h3>
                        <a href="{{ url('/berita/detail') }}">Baca Selengkapnya →</a>
                    </div>
                </article>

            </div>
        </div>
    </section>

@endsection