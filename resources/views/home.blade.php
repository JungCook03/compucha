@extends('layouts.app')

@php
    $slides = collect($flavors)->map(fn ($f, $key) => [
        'key' => $key,
        'name' => $f['name'],
        'tagline' => $f['tagline'],
        'hero' => $f['hero'],
        'title' => $f['title'],
        'avatar' => asset($f['avatar']),
        'character' => $f['character'],
    ])->values();
    $first = $slides->first();
@endphp

@section('content')

    {{-- ============ HERO ============ --}}
    <section class="hero" id="top" data-hero data-slides='@json($slides)'
             style="--hero-title: {{ $first['title'] }};">
        <div class="hero__bgs" aria-hidden="true">
            @foreach ($slides as $i => $s)
                <span class="{{ $i === 0 ? 'is-active' : '' }}" style="background: {{ $s['hero'] }}"></span>
            @endforeach
        </div>

        <div class="hero__bubbles" aria-hidden="true">
            @for ($i = 0; $i < 14; $i++)
                <span style="--i: {{ $i }}"></span>
            @endfor
        </div>

        <div class="hero__counter">
            <span class="hero__index" data-hero-index>01</span>
            <span class="hero__progress"><i data-hero-progress></i></span>
            <button type="button" class="hero__next" aria-label="Hương vị tiếp theo" data-hero-next>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
            </button>
        </div>

        <h1 class="hero__title" data-hero-title>{{ $first['name'] }}</h1>

        <div class="hero__stage">
            <img class="hero__cans" src="{{ asset('images/cans-group.webp') }}"
                 alt="Ba lon KOMS Kombucha: Citrus Sunshine, Passion Breeze và Berry Dream" width="1200" height="956">
            <img class="hero__sticker" src="{{ asset($flavors['citrus']['avatar']) }}" alt="" aria-hidden="true" data-hero-sticker>
        </div>

        <div class="hero__copy">
            <p class="hero__lead">Kombucha lên men tự nhiên<br>cho những ngày <strong>vui tươi</strong></p>
            <p class="hero__tag" data-hero-tagline>{{ $first['tagline'] }}</p>
        </div>

        <div class="hero__actions">
            <a href="#flavors" class="btn btn--ghost">Chi tiết</a>
            <a href="#order" class="btn btn--sun" data-order-flavor="{{ $first['key'] }}" data-hero-order>Đặt hàng</a>
        </div>

        <div class="hero__thumbs" role="tablist" aria-label="Chọn hương vị">
            @foreach ($slides as $i => $s)
                <button type="button" role="tab" class="hero__thumb {{ $i === 0 ? 'is-active' : '' }}"
                        aria-selected="{{ $i === 0 ? 'true' : 'false' }}" aria-label="{{ $s['name'] }}"
                        data-hero-thumb="{{ $i }}">
                    <img src="{{ $s['avatar'] }}" alt="">
                </button>
            @endforeach
        </div>
    </section>

    {{-- ============ ABOUT ============ --}}
    <section class="about" id="about">
        <div class="about__text reveal">
            <h2 class="section-title">Về chúng tôi</h2>
            <p>
                <strong>KOMS Kombucha</strong> — trà lên men tự nhiên dành cho những ai yêu
                <em>lối sống lành mạnh</em> mà vẫn muốn mỗi ngày thật vui.
            </p>
            <p>
                Được ủ từ <em>trà xanh, trái cây tươi</em> và men SCOBY sống —
                ít đường, không chất bảo quản, sủi bọt tự nhiên.
            </p>
            <p class="about__slogan">Happy sips, bubbly days.</p>
        </div>

        <div class="bento">
            <div class="bento__tags reveal">
                <span class="tag tag--outline" style="--r:-12deg">Probiotic</span>
                <span class="tag tag--green" style="--r:4deg">B1, B6</span>
                <span class="tag tag--outline" style="--r:8deg">Vitamin C</span>
                <span class="tag tag--pink" style="--r:-6deg">Ít đường</span>
                <span class="tag tag--yellow" style="--r:3deg">Axit hữu cơ</span>
            </div>

            <article class="bento__card bento__card--mint reveal">
                <svg class="bento__shape" viewBox="0 0 100 100" aria-hidden="true"><path d="M50 88 14 52a20 20 0 0 1 36-28 20 20 0 0 1 36 28z"/></svg>
                <h3>Khỏe từ<br>bên trong</h3>
                <p>Lợi khuẩn sống hỗ trợ tiêu hóa và một lối sống năng động</p>
            </article>

            <article class="bento__card bento__card--orange reveal">
                <svg class="bento__shape" viewBox="0 0 100 100" aria-hidden="true"><circle cx="30" cy="30" r="14"/><circle cx="66" cy="22" r="9"/><circle cx="70" cy="62" r="18"/><circle cx="28" cy="74" r="8"/></svg>
                <h3>Vitamin<br>&amp; khoáng chất</h3>
            </article>

            <article class="bento__card bento__card--pink reveal">
                <svg class="bento__shape" viewBox="0 0 100 100" aria-hidden="true"><path d="M58 6 22 56h24l-8 38 40-54H54z"/></svg>
                <h3>Năng lượng</h3>
                <p>Tươi tỉnh suốt cả ngày</p>
            </article>

            <article class="bento__card bento__card--green reveal">
                <svg class="bento__shape" viewBox="0 0 100 100" aria-hidden="true"><path d="M90 10C40 10 10 40 14 88c48 4 78-26 76-78zM20 82 70 30"/></svg>
                <h3>100%</h3>
                <p>Lên men tự nhiên</p>
            </article>
        </div>
    </section>

    {{-- ============ FLAVORS ============ --}}
    <section class="flavors" id="flavors">
        <div class="flavors__decor" aria-hidden="true">
            <img src="{{ asset('images/char-sunny.webp') }}" class="float float--1" alt="">
            <img src="{{ asset('images/char-berry.webp') }}" class="float float--2" alt="">
            <svg class="spark spark--1" viewBox="0 0 24 24"><path d="M12 0c1 7 5 11 12 12-7 1-11 5-12 12-1-7-5-11-12-12 7-1 11-5 12-12z"/></svg>
            <svg class="spark spark--2" viewBox="0 0 24 24"><path d="M12 0c1 7 5 11 12 12-7 1-11 5-12 12-1-7-5-11-12-12 7-1 11-5 12-12z"/></svg>
            <svg class="spark spark--3" viewBox="0 0 24 24"><path d="M12 0c1 7 5 11 12 12-7 1-11 5-12 12-1-7-5-11-12-12 7-1 11-5 12-12z"/></svg>
        </div>

        <h2 class="section-title section-title--center reveal">Hương vị</h2>
        <p class="flavors__sub reveal">Ba người bạn trái cây trong mỗi lon 330 mL</p>

        <div class="flavors__wrap">
            <div class="flavors__track" data-flavor-track>
                @foreach ($flavors as $key => $f)
                    <article class="flavor reveal" style="--c: {{ $f['color'] }}; --a: {{ $f['accent'] }};">
                        <div class="flavor__media">
                            <span class="flavor__glow" aria-hidden="true"></span>
                            <img class="flavor__can" src="{{ asset($f['can']) }}" alt="Lon KOMS {{ $f['name'] }}" loading="lazy" width="506" height="1034">
                            <img class="flavor__buddy" src="{{ asset($f['avatar']) }}" alt="" aria-hidden="true" loading="lazy">
                        </div>
                        <div class="flavor__info">
                            <p class="flavor__mood">{{ $f['character'] }} · {{ $f['mood'] }}</p>
                            <p class="flavor__desc">{{ $f['description'] }}</p>
                        </div>
                        <a href="#order" class="flavor__pill" data-order-flavor="{{ $key }}">
                            <span>{{ $f['name'] }}</span>
                            <i aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></svg></i>
                        </a>
                    </article>
                @endforeach
            </div>

            <button type="button" class="flavors__arrow" aria-label="Xem hương vị tiếp theo" data-flavor-next>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
            </button>
        </div>
    </section>

    {{-- ============ ORDER ============ --}}
    <section class="order" id="order">
        <div class="order__bg" aria-hidden="true">
            <span></span><span></span><span></span><span></span>
        </div>

        <div class="order__intro">
            <h2>Chọn <br>KOMS <br>Kombucha</h2>
            <p>Nạp năng lượng <br>và lợi khuẩn <br>mỗi ngày!</p>
        </div>

        <figure class="order__visual">
            <img src="{{ asset('images/lifestyle.webp') }}" alt="Ba lon KOMS Kombucha" loading="lazy" width="785" height="672">
            <img class="order__buddy" src="{{ asset('images/char-berry.webp') }}" alt="" aria-hidden="true" loading="lazy">
        </figure>

        <form class="order__form" method="POST" action="{{ route('orders.store') }}" novalidate>
            @csrf

            @if (session('order_success'))
                <div class="alert alert--ok" role="status">{{ session('order_success') }}</div>
            @endif

            <label class="field">
                <span class="sr-only">Họ tên</span>
                <input type="text" name="name" placeholder="Họ tên" value="{{ old('name') }}" autocomplete="name" required maxlength="100"
                       @error('name') aria-invalid="true" @enderror>
                @error('name') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <label class="field">
                <span class="sr-only">Số điện thoại</span>
                <input type="tel" name="phone" placeholder="Số điện thoại" value="{{ old('phone') }}" autocomplete="tel" required
                       @error('phone') aria-invalid="true" @enderror>
                @error('phone') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <div class="field-row">
                <label class="field">
                    <span class="sr-only">Hương vị</span>
                    <select name="flavor" data-flavor-select @error('flavor') aria-invalid="true" @enderror>
                        @foreach ($flavors as $key => $f)
                            <option value="{{ $key }}" @selected(old('flavor', 'citrus') === $key)>{{ $f['name'] }}</option>
                        @endforeach
                    </select>
                    @error('flavor') <small class="field__error">{{ $message }}</small> @enderror
                </label>

                <label class="field field--qty">
                    <span class="sr-only">Số lượng</span>
                    <input type="number" name="quantity" min="1" max="99" value="{{ old('quantity', 6) }}" required
                           @error('quantity') aria-invalid="true" @enderror>
                    <em aria-hidden="true">lon</em>
                    @error('quantity') <small class="field__error">{{ $message }}</small> @enderror
                </label>
            </div>

            <label class="field">
                <span class="sr-only">Ghi chú</span>
                <textarea name="note" rows="4" placeholder="Ghi chú (địa chỉ, thời gian giao…)" maxlength="1000"
                          @error('note') aria-invalid="true" @enderror>{{ old('note') }}</textarea>
                @error('note') <small class="field__error">{{ $message }}</small> @enderror
            </label>

            <button type="submit" class="btn btn--ghost btn--send">Gửi đơn</button>
        </form>
    </section>

@endsection
