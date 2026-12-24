<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>429 Terlalu Banyak Percobaan — Universitas Islam Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-chrome-dark text-on-surface font-body relative p-gutter-xl">
    <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <main class="relative z-10 w-full max-w-md bg-surface border-2 border-accent rounded-lg shadow-xl p-gutter-xl flex flex-col items-center gap-gutter-md text-center">
        <div class="w-16 h-16 rounded-full bg-error-container text-error flex items-center justify-center">
            <span class="material-symbols-outlined text-headline-md" aria-hidden="true">hourglass_top</span>
        </div>
        <span class="text-label-md text-error">429 • Terlalu Banyak Permintaan</span>
        <h1 class="font-headline text-headline-md text-primary">Percobaan login terlalu banyak</h1>
        <p class="text-body-md text-on-surface-variant">
            Demi keamanan, login sementara dibatasi. Silakan coba lagi dalam
            <strong class="tabular-nums">{{ (int) ($exception->getHeaders()['Retry-After'] ?? 60) }} detik</strong>.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-gutter-sm pt-gutter-sm">
            <a href="{{ route('admin.login') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-primary text-on-primary font-label text-label-lg hover:bg-primary-dark transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
                <span>Kembali ke Login</span>
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded border border-outline bg-surface text-on-surface font-label text-label-lg hover:bg-surface-cream">Portal Utama</a>
        </div>
    </main>
</body>
</html>
