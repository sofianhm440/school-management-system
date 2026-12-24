@extends('public.layouts.app')

@section('title', 'Berita Sekolah - SD Cendekia Bangsa')

@section('content')

    {{-- NEWS HERO --}}
    <section class="news-hero">

        <div class="news-hero-container">

            {{-- HEADING --}}
            <div class="news-hero-heading reveal">
                <div>
                    <span>INFORMASI SEKOLAH</span>
                    <h1>
                        Berita dan Cerita
                        <span>SD Cendekia Bangsa</span>
                    </h1>
                </div>

                <p>
                    Intip keseruan kegiatan, prestasi, dan berbagai
                    cerita menarik dari siswa SD Cendekia Bangsa.
                    Selalu ada hal baru untuk dibagikan!
                </p>
            </div>

            {{-- NEWS GRID --}}
            <div class="news-hero-grid">

                {{-- BERITA UTAMA --}}
                <article class="news-featured reveal reveal-delay-1">

                    <a href="{{ url('/berita/detail') }}">
                        <div class="news-featured-image">
                            <img src="{{ asset('images/kegiatan-siswa.jpeg') }}" alt="Kegiatan utama SD Cendekia Bangsa">
                        </div>

                        <div class="news-featured-content">
                            <span class="news-category">KEGIATAN SEKOLAH</span>

                            <h2>
                                Siswa SD Cendekia Bangsa
                                Mengikuti Kegiatan Pembelajaran Kreatif
                            </h2>

                            <p>
                                Berbagai pengalaman belajar yang
                                menyenangkan menjadi bagian dari
                                perjalanan siswa dalam mengembangkan potensi.
                            </p>

                            <span class="news-date">Berita Sekolah</span>
                        </div>
                    </a>

                </article>

                {{-- BERITA PENDAMPING --}}
                <div class="news-secondary">

                    <article class="news-secondary-card reveal reveal-delay-2">

                        <a href="{{ url('/berita/detail') }}">
                            <div class="news-secondary-image">
                                <img src="{{ asset('images/prestasi.jpeg') }}" alt="Prestasi siswa sekolah">
                            </div>

                            <div class="news-secondary-content">
                                <span class="news-category">PRESTASI</span>

                                <h3>
                                    Mengapresiasi Kreativitas
                                    dan Bakat Peserta Didik
                                </h3>

                                <span class="news-date">Berita Sekolah</span>
                            </div>
                        </a>

                    </article>

                    <article class="news-secondary-card reveal reveal-delay-3">

                        <a href="{{ url('/berita/detail') }}">
                            <div class="news-secondary-image">
                                <img src="{{ asset('images/kebersamaan.jpeg') }}" alt="Aktivitas kebersamaan siswa">
                            </div>

                            <div class="news-secondary-content">
                                <span class="news-category">AKTIVITAS SISWA</span>

                                <h3>
                                    Membangun Kebersamaan
                                    Melalui Aktivitas Sekolah
                                </h3>

                                <span class="news-date">Berita Sekolah</span>
                            </div>
                        </a>

                    </article>

                </div>

            </div>

        </div>

    </section>

    {{-- ALL NEWS --}}
    <section class="all-news">

        <div class="all-news-container">

            <div class="all-news-heading reveal">
                <div>
                    <span>KABAR SEKOLAH</span>
                    <h2>
                        Berita <span>Terbaru</span>
                    </h2>
                </div>

                <p>
                    Ikuti berbagai cerita, kegiatan,
                    dan informasi menarik dari sekolah kami.
                </p>
            </div>

            {{-- NEWS FILTER --}}
            <div class="news-filter">
                <button class="news-filter-button active" data-filter="all">Semua</button>
                <button class="news-filter-button" data-filter="kegiatan">Kegiatan Sekolah</button>
                <button class="news-filter-button" data-filter="prestasi">Prestasi</button>
                <button class="news-filter-button" data-filter="akademik">Akademik</button>
                <button class="news-filter-button" data-filter="pengumuman">Pengumuman</button>
            </div>

            {{-- NEWS GRID --}}
            <div class="all-news-grid">

                <article class="all-news-card reveal reveal-delay-1" data-category="kegiatan">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-1.jpeg') }}" alt="Kegiatan siswa">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">KEGIATAN SEKOLAH</span>
                        <span class="all-news-date">Berita Sekolah</span>

                        <h3>Kegiatan Belajar yang Kreatif dan Menyenangkan</h3>

                        <a href="{{  url('berita/detail')  }}" class="news-read-more">
                            Baca Selengkapnya <span>→</span>
                        </a>
                    </div>
                </article>

                <article class="all-news-card reveal reveal-delay-2" data-category="prestasi">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-2.jpeg') }}" alt="Prestasi siswa">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">PRESTASI</span>
                        <span class="all-news-date">Berita Sekolah</span>

                        <h3>Apresiasi atas Prestasi dan Bakat Siswa</h3>

                        <a href="#" class="news-read-more">
                            Baca Selengkapnya <span>→</span>
                        </a>
                    </div>
                </article>

                <article class="all-news-card reveal reveal-delay-3" data-category="akademik">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-3.jpeg') }}" alt="Aktivitas akademik">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">AKADEMIK</span>
                        <span class="all-news-date">Berita Sekolah</span>

                        <h3>Mengembangkan Rasa Ingin Tahu Melalui Sains</h3>

                        <a href="#" class="news-read-more">
                            Baca Selengkapnya <span>→</span>
                        </a>
                    </div>
                </article>

                {{-- NEWS CARD 4 --}}
                <article class="all-news-card reveal" data-category="kegiatan">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-outbound.jpeg') }}" alt="Kegiatan outbound siswa">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">KEGIATAN SEKOLAH</span>

                        <h3>Keseruan Siswa dalam Kegiatan Outbound Sekolah</h3>

                        <p>
                            Berbagai permainan seru membantu siswa belajar
                            bekerja sama, percaya diri, dan saling mendukung.
                        </p>

                        <a href="{{ url('/berita/detail') }}" class="news-read-more">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>

                {{-- NEWS CARD 5 --}}
                <article class="all-news-card reveal" data-category="prestasi">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-menggambar.jpeg') }}" alt="Siswa mengikuti kompetisi menggambar">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">PRESTASI</span>

                        <h3>Siswa Meraih Prestasi dalam Kompetisi Menggambar</h3>

                        <p>
                            Kreativitas dan semangat berkarya siswa mendapatkan
                            apresiasi melalui kompetisi menggambar.
                        </p>

                        <a href="{{ url('/berita/detail') }}" class="news-read-more">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>

                {{-- NEWS CARD 6 --}}
                <article class="all-news-card reveal" data-category="akademik">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-sains.jpeg') }}" alt="Siswa melakukan eksperimen sains">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">AKADEMIK</span>

                        <h3>Eksperimen Sains Sederhana di Dalam Kelas</h3>

                        <p>
                            Siswa mengenal berbagai konsep sains melalui
                            percobaan sederhana yang menarik dan interaktif.
                        </p>

                        <a href="{{ url('/berita/detail') }}" class="news-read-more">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>

                {{-- NEWS CARD 7 --}}
                <article class="all-news-card reveal" data-category="kegiatan">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-pendidikan.jpeg') }}" alt="Peringatan Hari Pendidikan Nasional">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">KEGIATAN SEKOLAH</span>

                        <h3>Peringatan Hari Pendidikan Nasional di Sekolah</h3>

                        <p>
                            Siswa dan guru merayakan semangat pendidikan
                            melalui kegiatan kebersamaan yang penuh makna.
                        </p>

                        <a href="{{ url('/berita/detail') }}" class="news-read-more">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>

                {{-- NEWS CARD 8 --}}
                <article class="all-news-card reveal" data-category="pengumuman">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-ppdb.jpeg') }}" alt="Informasi penerimaan peserta didik baru">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">PENGUMUMAN</span>
                        <h3>Informasi Penerimaan Peserta Didik Baru</h3>
                        <p>Informasi pendaftaran peserta didik baru SD Cendekia Bangsa untuk tahun ajaran mendatang.</p>
                        <a href="{{ url('/berita/detail') }}" class="news-read-more">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>

                {{-- NEWS CARD 9 --}}
                <article class="all-news-card reveal" data-category="akademik">
                    <div class="all-news-image">
                        <img src="{{ asset('images/news-mtk.jpeg') }}" alt="Siswa belajar matematika melalui permainan">
                    </div>

                    <div class="all-news-content">
                        <span class="news-category">AKADEMIK</span>
                        <h3>Belajar Matematika Menjadi Lebih Menyenangkan</h3>
                        <p>Siswa mengenal konsep matematika melalui permainan interaktif yang melatih logika dan kemampuan
                            berhitung.</p>
                        <a href="{{ url('/berita/detail') }}" class="news-read-more">
                            Baca Selengkapnya →
                        </a>
                    </div>
                </article>

            </div>

        </div>

        {{-- NEWS PAGINATION --}}
        <div class="news-pagination">

            <button class="pagination-button" disabled>
                ←
            </button>

            <button class="pagination-number active">1</button>
            <button class="pagination-number">2</button>
            <button class="pagination-number">3</button>

            <button class="pagination-button">
                →
            </button>

        </div>

    </section>

@endsection
