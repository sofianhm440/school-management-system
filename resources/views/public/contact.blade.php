@extends('public.layouts.app')

@section('title', 'Kontak - SD Cendekia Bangsa')

@section('content')

    {{-- CONTACT HERO --}}
    <section class="contact-hero">
        <div class="contact-hero-content reveal">

            <span class="contact-eyebrow">
                HUBUNGI KAMI
            </span>

            <h1>
                Kami Siap
                <span>Menyapa Anda</span>
            </h1>

            <p>
                Punya pertanyaan seputar sekolah, program pembelajaran,
                atau penerimaan siswa baru? Jangan ragu untuk
                menghubungi kami.
            </p>

        </div>
    </section>

    {{-- CONTACT INFORMATION --}}
    <section class="contact-information">
        <div class="contact-information-container">

            <div class="contact-section-heading reveal">
                <span>INFORMASI SEKOLAH</span>
                <h2>Terhubung dengan Kami</h2>
                <p>
                    Kami siap membantu menjawab pertanyaan
                    dan memberikan informasi yang Anda butuhkan.
                </p>
            </div>

            <div class="contact-information-grid">

                <div class="contact-info-item reveal">
                    <div class="contact-info-icon">📍</div>
                    <h3>Alamat Sekolah</h3>
                    <p>[Alamat lengkap sekolah]</p>
                </div>

                <div class="contact-info-item reveal reveal-delay-1">
                    <div class="contact-info-icon">📞</div>
                    <h3>Telepon</h3>
                    <p>[Nomor telepon sekolah]</p>
                </div>

                <div class="contact-info-item reveal reveal-delay-2">
                    <div class="contact-info-icon">✉️</div>
                    <h3>Email</h3>
                    <p>[Email resmi sekolah]</p>
                </div>

                <div class="contact-info-item reveal reveal-delay-3">
                    <div class="contact-info-icon">🕒</div>
                    <h3>Jam Operasional</h3>
                    <p>[Hari dan jam operasional]</p>
                </div>

            </div>

        </div>
    </section>

    {{-- CONTACT LOCATION --}}
    <section class="contact-location">
        <div class="contact-location-container">

            <div class="contact-section-heading reveal">
                <span>LOKASI KAMI</span>
                <h2>Temukan Lokasi Sekolah</h2>
                <p>
                    Kami menantikan kunjungan Anda
                    ke SD Cendekia Bangsa.
                </p>
            </div>

            <div class="contact-map">
                <iframe src="https://www.google.com/maps?q=Jakarta&z=14&output=embed" loading="lazy" allowfullscreen
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </section>

    {{-- CONTACT FORM --}}
    <section class="contact-form-section">
        <div class="contact-form-container">

            <div class="contact-form-heading reveal">
                <span>KIRIM PESAN</span>
                <h2>Ada yang Ingin Ditanyakan?</h2>
                <p>
                    Tuliskan pesan Anda. Kami siap membantu
                    memberikan informasi yang dibutuhkan.
                </p>
            </div>

            <form class="contact-form reveal">

                <div class="contact-form-row">
                    <div class="contact-form-group">
                        <label for="contact-name">Nama Lengkap</label>
                        <input type="text" id="contact-name" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="contact-form-group">
                        <label for="contact-email">Alamat Email</label>
                        <input type="email" id="contact-email" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="contact-form-group">
                    <label for="contact-subject">Subjek Pesan</label>
                    <input type="text" id="contact-subject" placeholder="Topik yang ingin ditanyakan" required>
                </div>

                <div class="contact-form-group">
                    <label for="contact-message">Pesan Anda</label>
                    <textarea id="contact-message" rows="6" placeholder="Tuliskan pesan Anda di sini..."
                        required></textarea>
                </div>

                <button type="submit" class="contact-submit-button">
                    Kirim Pesan
                    <span>→</span>
                </button>

            </form>

        </div>
    </section>

    {{-- CONTACT CTA --}}
    <section class="contact-cta">
        <div class="contact-cta-content reveal">

            <span>SD CENDEKIA BANGSA</span>

            <h2>
                Mari Mulai Perjalanan
                <span>Belajar Bersama Kami</span>
            </h2>

            <p>
                Berikan kesempatan kepada putra-putri Anda
                untuk tumbuh, belajar, dan meraih masa depan
                bersama SD Cendekia Bangsa.
            </p>

            <a href="{{ url('/ppdb') }}">
                Informasi Pendaftaran
                <span>→</span>
            </a>

        </div>
    </section>

@endsection