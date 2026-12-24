@extends('public.layouts.app')

@section('title', 'Galeri - SD Cendekia Bangsa')

@section('content')

    {{-- GALLERY HERO --}}
    <section class="gallery-hero">
        <div class="gallery-hero-content reveal">
            <span class="gallery-eyebrow">
                GALERI SEKOLAH
            </span>

            <h1>
                Cerita dan Momen
                <span>Berharga</span>
            </h1>

            <p>
                Setiap kegiatan punya cerita.
                Lihat berbagai momen seru, kreativitas,
                dan pengalaman belajar siswa SD Cendekia Bangsa.
            </p>
        </div>
    </section>

    {{-- GALLERY COLLECTION --}}
    <section class="gallery-collection">
        <div class="gallery-collection-container">

            <div class="gallery-section-heading reveal">
                <span>KENANGAN SEKOLAH</span>
                <h2>Potret Kegiatan Siswa</h2>
                <p>
                    Berbagai momen yang menggambarkan semangat,
                    kebersamaan, dan pengalaman belajar siswa.
                </p>
            </div>

            <div class="gallery-category">
                <button class="gallery-filter active" data-filter="all">
                    Semua
                </button>

                <button class="gallery-filter" data-filter="kegiatan">
                    Kegiatan Sekolah
                </button>

                <button class="gallery-filter" data-filter="prestasi">
                    Prestasi
                </button>

                <button class="gallery-filter" data-filter="pembelajaran">
                    Pembelajaran
                </button>

                <button class="gallery-filter" data-filter="ekstrakurikuler">
                    Ekstrakurikuler
                </button>
            </div>

        </div>
    </section>

    {{-- GALLERY PHOTO GRID --}}
    <div class="gallery-photo-grid">

        <div class="gallery-photo-item large" data-category="kegiatan">
            <img src="{{ asset('images/grid-outbound.jpeg') }}" alt="Kegiatan outbound siswa">
            <div class="gallery-photo-overlay">
                <span>Kegiatan Sekolah</span>
                <h3>Keseruan Outbound Siswa</h3>
            </div>
        </div>

        <div class="gallery-photo-item" data-category="kegiatan">
            <img src="{{ asset('images/grid-hardiknas.jpeg') }}" alt="Peringatan Hari Pendidikan Nasional">
            <div class="gallery-photo-overlay">
                <span>Kegiatan Sekolah</span>
                <h3>Peringatan Hardiknas</h3>
            </div>
        </div>

        <div class="gallery-photo-item" data-category="prestasi">
            <img src="{{ asset('images/grid-menggambar.jpeg') }}" alt="Lomba menggambar siswa">
            <div class="gallery-photo-overlay">
                <span>Prestasi</span>
                <h3>Kreativitas dalam Menggambar</h3>
            </div>
        </div>

        <div class="gallery-photo-item" data-category="pembelajaran">
            <img src="{{ asset('images/grid-sains.jpeg') }}" alt="Eksperimen sains siswa">
            <div class="gallery-photo-overlay">
                <span>Pembelajaran</span>
                <h3>Eksperimen Sains</h3>
            </div>
        </div>

        <div class="gallery-photo-item" data-category="pembelajaran">
            <img src="{{ asset('images/grid-mtk.jpeg') }}" alt="Belajar matematika siswa">
            <div class="gallery-photo-overlay">
                <span>Pembelajaran</span>
                <h3>Belajar Matematika</h3>
            </div>
        </div>

        <div class="gallery-photo-item" data-category="kegiatan">
            <img src="{{ asset('images/grid-ppdb.jpeg') }}" alt="Informasi penerimaan peserta didik baru">
            <div class="gallery-photo-overlay">
                <span>Kegiatan Sekolah</span>
                <h3>Penerimaan Peserta Didik Baru</h3>
            </div>
        </div>

        {{-- GALLERY LIGHTBOX --}}
        <div class="gallery-lightbox">
            <button class="gallery-lightbox-close">&times;</button>

            <img src="" alt="Preview foto galeri">
        </div>

    </div>

    {{-- GALLERY CTA --}}
    <section class="gallery-cta">
        <div class="gallery-cta-content reveal">
            <span>SD CENDEKIA BANGSA</span>

            <h2>
                Setiap Momen Adalah
                <span>Cerita Berharga</span>
            </h2>

            <p>
                Bersama kami, setiap pengalaman menjadi
                bagian dari perjalanan belajar dan tumbuh.
            </p>

            <a href="{{ url('/profil') }}">
                Kenali Sekolah Kami
                <span>→</span>
            </a>
        </div>
    </section>

@endsection