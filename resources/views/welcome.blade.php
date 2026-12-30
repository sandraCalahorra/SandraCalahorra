<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfolio de Sandra Calahorra. Diseño UI/UX, frontend y backend.">
    <title>Sandra Calahorra — {{ $home['hero']['role'] }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=2" sizes="32x32">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <script>
        try {
            document.documentElement.dataset.theme = localStorage.getItem('portfolio-theme')
                ?? (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        } catch {}
        // Si algo falla o tarda demasiado, la pantalla de carga no se queda puesta.
        setTimeout(() => document.getElementById('loader')?.remove(), 6000);
    </script>
    <style>
        #loader { position: fixed; inset: 0; z-index: 50; display: grid; place-items: center; background: #f8f7f3; transition: opacity .35s; }
        #loader.done { opacity: 0; pointer-events: none; }
        #loader div { position: relative; display: grid; place-items: center; width: 84px; height: 84px; }
        #loader img { width: 60px; height: 60px; }
        #loader div::before { content: ''; position: absolute; inset: 0; border: 2px solid #dedbe2; border-top-color: #7354a2; border-radius: 50%; animation: loader-spin .9s linear infinite; }
        [data-theme="dark"] #loader { background: #110e15; }
        [data-theme="dark"] #loader div::before { border-color: #332c39; border-top-color: #d2b6f4; }
        @keyframes loader-spin { to { transform: rotate(1turn); } }
    </style>
    <noscript><style>#loader { display: none; }</style></noscript>
    @vite('resources/js/app.js')
</head>
<body>
    <div id="loader" role="status" aria-label="Cargando la página"><div><img src="{{ asset('favicon.svg') }}?v=2" alt=""></div></div>
    <div id="app"></div>
    <script type="application/json" id="home-content">{!! json_encode($home, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR) !!}</script>
</body>
</html>
