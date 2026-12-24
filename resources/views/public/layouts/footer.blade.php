<footer class="footer">
    <div class="footer-container reveal">

        {{-- BRAND SEKOLAH --}}
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="footer-logo">
                <span class="footer-logo-icon">🎓</span>
                <span>SD Cendekia Bangsa</span>
            </a>

            <p>
                Tumbuh Ceria, Belajar, Berkarya.
                Bersama membangun generasi yang cerdas,
                kreatif, mandiri, dan berkarakter.
            </p>
        </div>

        {{-- NAVIGASI --}}
        <div class="footer-links">
            <h3>Jelajahi</h3>
            <a href="{{ url('/#') }}">Beranda</a>
            <a href="{{ url('/profil') }}">Profil Sekolah</a>
            <a href="{{ url('/akademik') }}">Akademik</a>
            <a href="{{ url('/berita') }}">Berita & Kegiatan</a>
            <a href="{{ url('/galeri') }}">Galeri</a>
        </div>

        {{-- INFORMASI KONTAK --}}
        <div class="footer-contact">
            <h3>Hubungi Kami</h3>

            <p>
                <span>📍</span>
                Jl. Pendidikan No. 10, Jakarta
            </p>

            <p>
                <span>✉️</span>
                info@cendekiabangsa.sch.id
            </p>

            <p>
                <span>☎️</span>
                (021) 12345678
            </p>
        </div>

    </div>

    {{-- COPYRIGHT --}}
    <div class="footer-bottom reveal reveal-delay-2">
        <p>
            &copy; {{ date('Y') }} SD Cendekia Bangsa.
            All Rights Reserved.
        </p>
        <span>Tumbuh Ceria, Belajar, Berkarya.</span>
    </div>
</footer>