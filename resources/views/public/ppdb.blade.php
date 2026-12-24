@extends('public.layouts.app')

@section('title', 'PPDB - SD Cendekia Bangsa')

@section('content')

    {{-- PPDB HERO --}}
    <section class="ppdb-hero">
        <div class="ppdb-hero-content reveal">

            <span class="ppdb-eyebrow">
                PENERIMAAN PESERTA DIDIK BARU
            </span>

            <h1>
                Awali Langkah Hebat
                <span>Bersama Kami</span>
            </h1>

            <p>
                Berikan pengalaman belajar yang menyenangkan,
                lingkungan yang positif, dan kesempatan berkembang
                bagi putra-putri Anda bersama SD Cendekia Bangsa.
            </p>

            <a href="#ppdb-information" class="ppdb-hero-button">
                Lihat Informasi Pendaftaran
                <span>↓</span>
            </a>

        </div>
    </section>

    {{-- PPDB INFORMATION --}}
    <section class="ppdb-information" id="ppdb-information">
        <div class="ppdb-information-container">

            <div class="ppdb-section-heading reveal">
                <span>INFORMASI PENDAFTARAN</span>
                <h2>Kenali Proses PPDB Kami</h2>
                <p>
                    Kami menyediakan proses pendaftaran yang mudah
                    agar orang tua dapat mempersiapkan kebutuhan
                    calon peserta didik dengan baik.
                </p>
            </div>

            <div class="ppdb-information-grid">

                {{-- PERSYARATAN --}}
                <div class="ppdb-info-item reveal">
                    <div class="ppdb-info-number">01</div>
                    <h3>Persyaratan</h3>
                    <p>Siapkan beberapa dokumen berikut:</p>

                    <ol>
                        <li>Akta kelahiran calon siswa</li>
                        <li>Kartu Keluarga</li>
                        <li>Pas foto calon siswa</li>
                        <li>Dokumen pendukung lainnya</li>
                    </ol>
                </div>

                {{-- ALUR PENDAFTARAN --}}
                <div class="ppdb-info-item reveal reveal-delay-1">
                    <div class="ppdb-info-number">02</div>
                    <h3>Alur Pendaftaran</h3>
                    <p>Ikuti tahapan pendaftaran berikut:</p>

                    <ol>
                        <li>Mengisi formulir pendaftaran</li>
                        <li>Melengkapi dokumen</li>
                        <li>Proses verifikasi data</li>
                        <li>Informasi hasil pendaftaran</li>
                    </ol>
                </div>

                {{-- JADWAL --}}
                <div class="ppdb-info-item reveal reveal-delay-2">
                    <div class="ppdb-info-number">03</div>
                    <h3>Jadwal PPDB</h3>
                    <p>
                        Informasi periode pendaftaran dan tahapan
                        seleksi akan diumumkan oleh pihak sekolah.
                    </p>

                    <span class="ppdb-schedule-status">
                        Jadwal segera diumumkan
                    </span>
                </div>

            </div>

        </div>
    </section>

    {{-- PPDB REGISTRATION FORM --}}
    <section class="ppdb-registration">
        <div class="ppdb-registration-container">

            <div class="ppdb-section-heading reveal">
                <span>FORMULIR PENDAFTARAN</span>
                <h2>Daftarkan Calon Siswa</h2>
                <p>
                    Lengkapi informasi berikut untuk memulai
                    proses pendaftaran di SD Cendekia Bangsa.
                </p>
            </div>

            <form class="ppdb-registration-form">

                {{-- DATA CALON SISWA --}}
                <div class="ppdb-form-subheading">
                    <span>01</span>
                    <h3>Data Calon Siswa</h3>
                </div>

                <div class="ppdb-form-grid">

                    <div class="ppdb-form-group">
                        <label for="student-name">Nama Lengkap</label>
                        <input type="text" id="student-name" placeholder="Nama lengkap calon siswa" required>
                    </div>

                    <div class="ppdb-form-group">
                        <label for="student-birth">Tanggal Lahir</label>
                        <input type="date" id="student-birth" required>
                    </div>

                    <div class="ppdb-form-group">
                        <label for="student-gender">Jenis Kelamin</label>
                        <select id="student-gender" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="laki-laki">Laki-laki</option>
                            <option value="perempuan">Perempuan</option>
                        </select>
                    </div>

                    <div class="ppdb-form-group">
                        <label for="student-school">Asal TK</label>
                        <input type="text" id="student-school" placeholder="Nama TK sebelumnya">
                    </div>

                    <div class="ppdb-form-group full">
                        <label for="student-address">Alamat Lengkap</label>
                        <textarea id="student-address" rows="4" placeholder="Masukkan alamat calon siswa"
                            required></textarea>
                    </div>

                </div>

                {{-- DATA ORANG TUA --}}
                <div class="ppdb-form-subheading">
                    <span>02</span>
                    <h3>Data Orang Tua / Wali</h3>
                </div>

                <div class="ppdb-form-grid">

                    <div class="ppdb-form-group">
                        <label for="parent-name">Nama Orang Tua / Wali</label>
                        <input type="text" id="parent-name" placeholder="Nama lengkap orang tua" required>
                    </div>

                    <div class="ppdb-form-group">
                        <label for="parent-phone">Nomor WhatsApp</label>
                        <input type="tel" id="parent-phone" placeholder="08xxxxxxxxxx" required>
                    </div>

                    <div class="ppdb-form-group full">
                        <label for="parent-email">Alamat Email</label>
                        <input type="email" id="parent-email" placeholder="nama@email.com" required>
                    </div>

                </div>

                <button type="submit" class="ppdb-submit-button">
                    Kirim Pendaftaran <span>→</span>
                </button>

            </form>

        </div>
    </section>

    {{-- PPDB FAQ --}}
    <section class="ppdb-faq">
        <div class="ppdb-faq-container">

            <div class="ppdb-section-heading reveal">
                <span>PERTANYAAN UMUM</span>
                <h2>Hal yang Sering Ditanyakan</h2>
                <p>
                    Beberapa informasi yang mungkin ingin diketahui
                    orang tua sebelum mendaftarkan putra-putrinya.
                </p>
            </div>

            <div class="ppdb-faq-list">

                <div class="ppdb-faq-item">
                    <button type="button" class="ppdb-faq-question">
                        Apa saja persyaratan pendaftaran?
                        <span>+</span>
                    </button>
                    <div class="ppdb-faq-answer">
                        <p>
                            Calon siswa perlu menyiapkan akta kelahiran,
                            kartu keluarga, pas foto, serta dokumen
                            pendukung lainnya sesuai ketentuan sekolah.
                        </p>
                    </div>
                </div>

                <div class="ppdb-faq-item ">
                    <button type="button" class="ppdb-faq-question">
                        Bagaimana cara mendaftarkan calon siswa?
                        <span>+</span>
                    </button>
                    <div class="ppdb-faq-answer">
                        <p>
                            Orang tua dapat mengisi formulir pendaftaran
                            pada halaman ini dan melengkapi informasi
                            yang dibutuhkan.
                        </p>
                    </div>
                </div>

                <div class="ppdb-faq-item">
                    <button type="button" class="ppdb-faq-question">
                        Bagaimana mengetahui status pendaftaran?
                        <span>+</span>
                    </button>
                    <div class="ppdb-faq-answer">
                        <p>
                            Informasi mengenai status pendaftaran akan
                            disampaikan oleh pihak sekolah setelah
                            proses verifikasi data.
                        </p>
                    </div>
                </div>

                <div class="ppdb-faq-item">
                    <button type="button" class="ppdb-faq-question">
                        Apakah orang tua bisa menghubungi sekolah?
                        <span>+</span>
                    </button>
                    <div class="ppdb-faq-answer">
                        <p>
                            Tentu. Orang tua dapat menghubungi sekolah
                            melalui informasi kontak yang tersedia
                            pada halaman kontak.
                        </p>
                    </div>
                </div>

            </div>

        </div>
    </section>

    {{-- PPDB CTA --}}
    <section class="ppdb-cta">
        <div class="ppdb-cta-content">
            <span>SD CENDEKIA BANGSA</span>

            <h2>
                Masa Depan Cerah Dimulai
                <span>dari Langkah Pertama</span>
            </h2>

            <p>
                Mari tumbuh, belajar, dan berkarya bersama
                dalam lingkungan pendidikan yang positif
                dan menyenangkan.
            </p>

            <a href="{{ url('/kontak') }}">
                Hubungi Kami <span>→</span>
            </a>
        </div>
    </section>

@endsection