/* KOMS Kombucha – tương tác trang chủ */
(() => {
    const root = document.documentElement;
    root.classList.add('js');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    /* ---------- Header ---------- */
    const header = document.querySelector('[data-header]');
    const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 10);
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    const toggle = document.querySelector('[data-nav-toggle]');
    const menu = document.querySelector('[data-mobile-menu]');
    const setMenu = (open) => {
        if (!toggle || !menu) return;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Đóng menu' : 'Mở menu');
        menu.hidden = !open;
    };
    toggle?.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
    menu?.addEventListener('click', (e) => { if (e.target.closest('a')) setMenu(false); });

    /* ---------- Hero slider ---------- */
    const hero = document.querySelector('[data-hero]');
    if (hero) {
        const slides = JSON.parse(hero.dataset.slides || '[]');
        const bgs = hero.querySelectorAll('.hero__bgs span');
        const title = hero.querySelector('[data-hero-title]');
        const tagline = hero.querySelector('[data-hero-tagline]');
        const sticker = hero.querySelector('[data-hero-sticker]');
        const index = hero.querySelector('[data-hero-index]');
        const progress = hero.querySelector('[data-hero-progress]');
        const orderBtn = hero.querySelector('[data-hero-order]');
        const thumbs = hero.querySelectorAll('[data-hero-thumb]');
        const DURATION = 6000;
        let current = 0;
        let timer = null;

        const restartProgress = () => {
            if (!progress) return;
            progress.classList.remove('is-running');
            void progress.offsetWidth; // reflow để chạy lại animation
            if (!reduceMotion) {
                progress.style.setProperty('--dur', `${DURATION}ms`);
                progress.classList.add('is-running');
            }
        };

        const go = (i) => {
            const n = slides.length;
            current = ((i % n) + n) % n;
            const s = slides[current];

            bgs.forEach((el, k) => el.classList.toggle('is-active', k === current));
            hero.style.setProperty('--hero-title', s.title);

            title.textContent = s.name;
            title.classList.remove('is-swapping');
            void title.offsetWidth;
            title.classList.add('is-swapping');

            if (tagline) tagline.textContent = s.tagline;
            if (orderBtn) orderBtn.dataset.orderFlavor = s.key;
            if (index) index.textContent = String(current + 1).padStart(2, '0');

            if (sticker) {
                sticker.classList.add('is-swapping');
                setTimeout(() => { sticker.src = s.avatar; sticker.classList.remove('is-swapping'); }, 300);
            }

            thumbs.forEach((t, k) => {
                t.classList.toggle('is-active', k === current);
                t.setAttribute('aria-selected', String(k === current));
            });

            restartProgress();
        };

        const schedule = () => {
            clearInterval(timer);
            if (!reduceMotion) timer = setInterval(() => go(current + 1), DURATION);
        };

        hero.querySelector('[data-hero-next]')?.addEventListener('click', () => { go(current + 1); schedule(); });
        thumbs.forEach((t) => t.addEventListener('click', () => { go(Number(t.dataset.heroThumb)); schedule(); }));

        // Tạm dừng khi rê chuột / tab ẩn
        hero.addEventListener('mouseenter', () => { clearInterval(timer); progress?.classList.remove('is-running'); });
        hero.addEventListener('mouseleave', () => { restartProgress(); schedule(); });
        document.addEventListener('visibilitychange', () => (document.hidden ? clearInterval(timer) : schedule()));

        restartProgress();
        schedule();
    }

    /* ---------- Chọn hương vị -> điền sẵn vào form ---------- */
    const select = document.querySelector('[data-flavor-select]');
    document.addEventListener('click', (e) => {
        const link = e.target.closest('[data-order-flavor]');
        if (link && select) select.value = link.dataset.orderFlavor;
    });

    /* ---------- Carousel hương vị ---------- */
    const track = document.querySelector('[data-flavor-track]');
    const wrap = track?.parentElement;
    const nextBtn = document.querySelector('[data-flavor-next]');
    // Chỉ hiện mũi tên khi track là vùng cuộn ngang (mobile) và thực sự tràn
    const checkOverflow = () => wrap?.classList.toggle(
        'has-overflow',
        getComputedStyle(track).overflowX !== 'visible' && track.scrollWidth > track.clientWidth + 4,
    );
    if (track) {
        checkOverflow();
        window.addEventListener('resize', checkOverflow);
        nextBtn?.addEventListener('click', () => {
            const card = track.querySelector('.flavor');
            const step = card ? card.getBoundingClientRect().width + 20 : track.clientWidth * 0.8;
            const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 8;
            track.scrollTo({ left: atEnd ? 0 : track.scrollLeft + step, behavior: 'smooth' });
        });
    }

    /* ---------- Reveal on scroll ---------- */
    const items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window && !reduceMotion) {
        const io = new IntersectionObserver((entries) => {
            entries.forEach((en) => {
                if (en.isIntersecting) {
                    en.target.classList.add('is-visible');
                    io.unobserve(en.target);
                }
            });
        }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
        items.forEach((el) => io.observe(el));
    } else {
        items.forEach((el) => el.classList.add('is-visible'));
    }
})();
