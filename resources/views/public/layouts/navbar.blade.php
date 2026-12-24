<header class="navbar">
    <div class="navbar-container">

        {{-- LOGO --}}
        <a href="{{ url('/')   }}" class="navbar-brand">
            <div class="brand-icon">
                <span>🎓</span>
            </div>

            <div class="brand-text">
                <h2>SD Cendekia Bangsa</h2>
                <p>Tumbuh Ceria, Belajar, Berkarya</p>
            </div>
        </a>

        {{-- HAMBURGER BUTTON --}}
        <button class="hamburger" id="hamburger" type="button" aria-label="Buka menu navigasi" aria-expanded="false"
            aria-controls="navbar-menu">
            <span></span>
            <span></span>
            <span></span>
        </button>

        {{-- NAVIGATION MENU --}}
        <nav class="navbar-menu" id="navbar-menu">
            <a href="{{  url('/')  }}" class="{{  request()->is('/') ? 'active' : ''  }}">Beranda</a>
            <a href="{{ url('/profil') }}" class="{{  request()->is('profil') ? 'active' : ''  }}">Profil</a>
            <a href="{{  url('/akademik')  }}" class="{{  request()->is('akademik') ? 'active' : ''  }}">Akademik</a>
            <a href="{{  url('/berita')  }}" class="{{  request()->is('berita') ? 'active' : ''  }}">Berita</a>
            <a href="{{  url('/galeri')  }}" class="{{  request()->is('galeri') ? 'active' : ''  }}">Galeri</a>
            <a href="{{  url('/kontak')  }}" class="{{  request()->is('kontak') ? 'active' : ''  }}">Kontak</a>
            <a href="{{  url('/ppdb')  }}" class="mobile-cta {{  request()->is('ppdb') ? 'active' : ''  }}">
                Daftar Sekarang
            </a>
        </nav>

        {{-- DESKTOP CTA --}}
        <a href="{{  url('/ppdb')  }}" class="navbar-cta">
            Daftar Sekarang
        </a>

    </div>
</header>