<footer class="site-footer" id="contact">
    <a href="{{ route('home') }}" class="site-footer__logo" aria-label="KOMS Kombucha">
        <img src="{{ asset('images/logo.webp') }}" alt="KOMS Kombucha" width="784" height="449" loading="lazy">
    </a>

    <ul class="site-footer__links">
        <li><a href="#about">Về chúng tôi</a></li>
        <li><a href="#flavors">Hương vị</a></li>
        <li><a href="#order">Đặt hàng</a></li>
        <li><a href="mailto:hello@koms.vn">hello@koms.vn</a></li>
    </ul>

    <div class="site-footer__social">
        <a href="#" aria-label="Facebook">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 8h2.5V4.5H14c-2.5 0-4 1.6-4 4V11H7.5v3.5H10V21h3.5v-6.5H16l.5-3.5h-3V8.8c0-.5.3-.8.5-.8z"/></svg>
        </a>
        <a href="#" aria-label="Instagram">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 7.3A4.7 4.7 0 1 0 12 16.7 4.7 4.7 0 0 0 12 7.3zm0 7.7a3 3 0 1 1 0-6 3 3 0 0 1 0 6zm4.9-8.9a1.1 1.1 0 1 1 0 2.2 1.1 1.1 0 0 1 0-2.2zM20.9 8c0-1.6-.4-3-1.5-4.1S16.9 2.4 15.3 2.4H8.7C7.1 2.4 5.7 2.8 4.6 3.9S3.1 6.4 3.1 8v8c0 1.6.4 3 1.5 4.1s2.5 1.5 4.1 1.5h6.6c1.6 0 3-.4 4.1-1.5s1.5-2.5 1.5-4.1V8zm-2 8.6c0 .9-.3 1.7-1 2.3-.6.6-1.4 1-2.3 1H8.4c-.9 0-1.7-.3-2.3-1-.6-.6-1-1.4-1-2.3V7.4c0-.9.3-1.7 1-2.3.6-.6 1.4-1 2.3-1h7.2c.9 0 1.7.3 2.3 1 .6.6 1 1.4 1 2.3v9.2z"/></svg>
        </a>
        <a href="#" aria-label="TikTok">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M16.6 3c.4 2.2 1.9 3.7 4 3.9v3.3c-1.5 0-2.9-.4-4-1.2v6.3A5.8 5.8 0 1 1 10.8 9.6v3.4a2.5 2.5 0 1 0 2.5 2.4V3h3.3z"/></svg>
        </a>
    </div>

    <p class="site-footer__copy">© {{ date('Y') }} KOMS Kombucha · Brewed to be playful.</p>
</footer>
