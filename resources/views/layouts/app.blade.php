<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'KOMS Kombucha — Happy sips, bubbly days')</title>
    <meta name="description" content="KOMS Kombucha – trà lên men tự nhiên với 3 hương vị trái cây: Citrus Sunshine, Passion Breeze, Berry Dream.">
    <meta name="theme-color" content="#FF751F">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Lexend:wght@300;400;500;600&display=swap" rel="stylesheet">

    <script>document.documentElement.classList.add('js')</script>
    <link rel="icon" type="image/webp" href="{{ asset('images/char-sunny.webp') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}">
</head>
<body>
    <div class="page">
        @include('partials.header')

        <main>
            @yield('content')
        </main>

        @include('partials.footer')
    </div>

    <script src="{{ asset('js/app.js') }}?v={{ filemtime(public_path('js/app.js')) }}" defer></script>
</body>
</html>
