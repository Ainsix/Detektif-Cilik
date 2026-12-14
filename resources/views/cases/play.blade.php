<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $level['title'] }}</title>
    <link rel="stylesheet" href="{{ asset('play/play.css') }}?v={{ filemtime(public_path('play/play.css')) }}">
</head>

<body>
    <header class="top">
        <a class="back" href="{{ route('cases.index') }}">‹ Peta Misi</a>
        <h1>{{ $level['title'] }}</h1>
        <button id="hint" type="button">💡 Petunjuk</button>
    </header>

    <main class="wrap">
        <div id="stage" class="stage"></div>
        <div id="say" role="status" aria-live="polite"></div>
    </main>

    <footer class="dock">
        <section class="bag-box">
            <h2>Tas Bukti</h2>
            <div id="bag" class="bag"></div>
        </section>
        <section class="notes-box">
            <h2>Catatan</h2>
            <ul id="notes"></ul>
        </section>
    </footer>

    <div id="win" class="modal" hidden>
        <div class="card">
            <h2 id="win-title"></h2>
            <p id="win-text"></p>
            <p id="win-lesson" class="lesson"></p>
            <p id="save-state" class="lesson" hidden></p>
            <a class="btn" href="{{ route('cases.index') }}">Kembali ke Peta Misi</a>
        </div>
    </div>

    <script>
        window.LEVEL = @json($level);
        window.SOLVE_URL = @json(route('cases.solve', $id));
    </script>
    <script src="{{ asset('play/play.js') }}?v={{ filemtime(public_path('play/play.js')) }}"></script>
</body>

</html>
