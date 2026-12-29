<footer class="site-footer" id="footer">
    <div class="footer-main">

        {{-- Identité de la marque --}}
        <div class="footer-brand">
            <a href="{{ url('/') }}" class="footer-logo-link" aria-label="OPTIQUE EMMANUEL - Accueil">
                <img
                    src="{{ asset('images/brand/logo.png') }}"
                    alt="OPTIQUE EMMANUEL"
                    class="footer-logo"
                    loading="lazy"
                >
            </a>

            <p class="footer-tagline">
                Votre regard mérite le meilleur.
            </p>

            <p class="footer-description">
                L'expertise optique au service de votre confort visuel,
                avec une attention particulière portée à chaque regard.
            </p>

            <div class="footer-socials">
                <a href="https://wa.me/22890977463"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Nous contacter sur WhatsApp">
                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                </a>

                <a href="mailto:emmanueldakou1@gmail.com"
                   aria-label="Nous envoyer un e-mail">
                    <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Navigation --}}
        <div class="footer-column">
            <span class="footer-label">Découvrir</span>

            <a href="{{ url('/') }}#univers">Notre univers</a>
            <a href="{{ url('/') }}#expertise">Notre expertise</a>
            <a href="{{ url('/') }}#collections">Nos collections</a>
            <a href="{{ url('/') }}#contact">Nous trouver</a>
        </div>

        {{-- Contact --}}
        <div class="footer-column">
            <span class="footer-label">Restons en contact</span>

            <a href="tel:+22890977463">
                <i class="fa-solid fa-phone" aria-hidden="true"></i>
                +228 90 97 74 63
            </a>

            <a href="mailto:emmanueldakou1@gmail.com">
                <i class="fa-regular fa-envelope" aria-hidden="true"></i>
                Nous écrire
            </a>

            <a href="https://wa.me/22890977463"
               target="_blank"
               rel="noopener noreferrer">
                <i class="fa-brands fa-whatsapp" aria-hidden="true"></i>
                WhatsApp
            </a>
        </div>

        {{-- Adresse --}}
        <div class="footer-column footer-location">
            <span class="footer-label">Notre adresse</span>

            <p>
                <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                Route vers Ségbé<br>
                Lomé, Togo
            </p>

            <a class="footer-map-link"
               href="https://www.google.com/maps/search/?api=1&query=OPTIQUE+EMMANUEL+Lome+Togo"
               target="_blank"
               rel="noopener noreferrer">
                Voir l'itinéraire
                <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            </a>
        </div>

    </div>

    {{-- Bas du footer --}}
    <div class="footer-bottom">
        <span>
            © {{ date('Y') }} OPTIQUE EMMANUEL.
            Tous droits réservés.
        </span>

        <span class="footer-bottom-signature">
            La vision et le style au même endroit.
        </span>

        <a href="#top" class="footer-back-top">
            Retour en haut
            <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
        </a>
    </div>
</footer>