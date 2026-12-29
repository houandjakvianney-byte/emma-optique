
<header class="site-header" data-header>
    <div class="nav-shell">
        <a href="{{ url('/') }}" class="nav-brand" aria-label="OPTIQUE EMMANUEL — Accueil">
            <img src="{{ asset('images/brand/logo.png') }}" alt="OPTIQUE EMMANUEL">
        </a>

        <nav class="desktop-nav" aria-label="Navigation principale">
            <a href="{{ url('/') }}#univers" data-nav-link>Notre univers</a>
            <a href="{{ url('/') }}#expertise" data-nav-link>Expertise</a>
            <a href="{{ url('/') }}#collections" data-nav-link>Collections</a>
            <a href="{{ url('/') }}#contact" data-nav-link>Nous trouver</a>
        </nav>

        <div class="nav-actions">
            <a class="nav-appointment" href="{{ \Illuminate\Support\Facades\Route::has('appointments.create') ? route('appointments.create') : url('/#contact') }}">
                <span>Prendre rendez-vous</span>
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>

            <button
                class="case-toggle"
                type="button"
                aria-label="Ouvrir le menu"
                aria-expanded="false"
                aria-controls="mobile-menu"
                data-menu-toggle
            >
                <span class="case-line case-line-top"></span>
                <span class="case-lens"></span>
                <span class="case-line case-line-bottom"></span>
            </button>
        </div>
    </div>

    <div class="mobile-menu" id="mobile-menu" data-mobile-menu inert>
        <div class="mobile-menu-inner">
            <p class="mobile-menu-eyebrow">OPTIQUE EMMANUEL · LOMÉ</p>

            <nav class="mobile-menu-links" aria-label="Navigation mobile">
                <a href="{{ url('/') }}#univers" data-menu-link>
                    <span>01</span> Notre univers
                </a>
                <a href="{{ url('/') }}#expertise" data-menu-link>
                    <span>02</span> Notre expertise
                </a>
                <a href="{{ url('/') }}#collections" data-menu-link>
                    <span>03</span> Collections
                </a>
                <a href="{{ url('/') }}#contact" data-menu-link>
                    <span>04</span> Nous trouver
                </a>
            </nav>

            <div class="mobile-menu-bottom">
                <a href="{{ \Illuminate\Support\Facades\Route::has('appointments.create') ? route('appointments.create') : url('/#contact') }}">
                    Prendre rendez-vous <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                </a>
                <p>Route vers Ségbé, Lomé, Togo</p>
            </div>
        </div>
    </div>
</header>
