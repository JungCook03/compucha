<header class="site-header" data-header>
    <nav class="nav" aria-label="Điều hướng chính">
        <ul class="nav__group nav__group--left">
            <li><a href="#about">Về chúng tôi</a></li>
            <li><a href="#flavors">Hương vị</a></li>
        </ul>

        <a href="{{ route('home') }}" class="nav__logo" aria-label="KOMS Kombucha – trang chủ">
            <img src="{{ asset('images/logo.webp') }}" alt="KOMS Kombucha" width="784" height="449">
        </a>

        <ul class="nav__group nav__group--right">
            <li><a href="#order">Đặt hàng</a></li>
            <li><a href="#contact">Liên hệ</a></li>
        </ul>

        <button class="nav__toggle" type="button" aria-label="Mở menu" aria-expanded="false" data-nav-toggle>
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mobile-menu" data-mobile-menu hidden>
        <a href="#about">Về chúng tôi</a>
        <a href="#flavors">Hương vị</a>
        <a href="#order">Đặt hàng</a>
        <a href="#contact">Liên hệ</a>
    </div>
</header>
