<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Klub Detektif Cilik')</title>

    {{-- Google Fonts --}}
    <link
        href="https://fonts.googleapis.com/css2?family=Special+Elite&family=Courier+Prime&family=Inter:wght@500&display=swap"
        rel="stylesheet">

    {{-- CSS Utama --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    {{-- Navbar (disembunyikan kalau halaman memakai @section('hideNavbar')) --}}
    @unless (View::hasSection('hideNavbar'))
        @include('layouts.navbar')
    @endunless

    {{-- Konten Halaman --}}
    <main>
        @yield('content')
    </main>

    {{-- JavaScript Utama --}}
    <script src="{{ asset('js/script.js') }}"></script>

</body>

</html>
