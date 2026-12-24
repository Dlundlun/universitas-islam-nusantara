<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator — Universitas Islam Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-chrome-dark text-on-surface font-body relative p-gutter-xl" x-data="{ showPassword: false }">
    <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>

    <main class="relative z-10 w-full max-w-md bg-surface border-2 border-accent rounded-lg shadow-xl p-gutter-xl flex flex-col gap-gutter-lg">
        <header class="flex flex-col items-center text-center gap-gutter-sm border-b border-outline-subtle pb-gutter-lg">
            <svg class="w-14 h-14" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                <rect x="2" y="2" width="36" height="36" rx="8" fill="#0F5132" stroke="#C9A227" stroke-width="1.5"></rect>
                <path d="M20 7l3.2 7.8L31 18l-7.8 3.2L20 29l-3.2-7.8L9 18l7.8-3.2z" stroke="#C9A227" stroke-width="1.5" fill="none"></path>
                <circle cx="20" cy="18" r="3" fill="#C9A227"></circle>
            </svg>
            <div class="flex flex-col gap-gutter-xs">
                <span class="text-label-sm text-warning">Portal Pengelola Konten</span>
                <h1 class="font-headline text-headline-md text-primary">Login Administrator</h1>
                <p class="text-body-sm text-on-surface-variant">Universitas Islam Nusantara</p>
            </div>
        </header>

        @if(session('status'))
            <div class="bg-primary-container text-on-primary-container rounded px-gutter-md py-gutter-sm text-body-sm" role="status">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}" class="flex flex-col gap-gutter-md" novalidate>
            @csrf

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Email Resmi</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">mail</span>
                    <input type="email" name="email" value="{{ old('email') }}" autocomplete="username" placeholder="admin@uninus.ac.id" required autofocus
                        class="w-full pl-10 pr-gutter-md py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary @error('email') border-error @enderror">
                </div>
                @error('email')
                    <span class="text-body-sm text-error" role="alert">{{ $message }}</span>
                @enderror
            </label>

            <label class="flex flex-col gap-gutter-xs">
                <span class="font-label text-label-md text-on-surface">Kata Sandi</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined absolute left-3 text-on-surface-variant text-title-md pointer-events-none" aria-hidden="true">lock</span>
                    <input :type="showPassword ? 'text' : 'password'" name="password" placeholder="Masukkan kata sandi" autocomplete="current-password" required
                        class="w-full pl-10 pr-10 py-gutter-sm rounded border border-outline bg-surface text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-1 focus:ring-primary @error('password') border-error @enderror">
                    <button type="button" x-on:click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'" class="absolute right-3 text-on-surface-variant hover:text-primary">
                        <span class="material-symbols-outlined text-title-md" x-text="showPassword ? 'visibility_off' : 'visibility'" aria-hidden="true">visibility</span>
                    </button>
                </div>
                @error('password')
                    <span class="text-body-sm text-error" role="alert">{{ $message }}</span>
                @enderror
            </label>

            <label class="inline-flex items-center gap-gutter-xs text-body-sm text-on-surface-variant cursor-pointer w-fit">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="rounded border-outline text-primary focus:ring-primary">
                <span>Ingat sesi ini</span>
            </label>

            <button type="submit" class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-gutter-sm rounded bg-accent text-on-accent font-label text-label-lg hover:opacity-90 transition-colors duration-150 mt-gutter-xs">
                <span>Masuk ke Dashboard</span>
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">login</span>
            </button>
        </form>

        <footer class="pt-gutter-md border-t border-outline-subtle flex items-center justify-between text-body-sm">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-gutter-xs text-primary hover:text-primary-dark font-bold">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_back</span>
                <span>Kembali ke Portal Utama</span>
            </a>
        </footer>
    </main>
</body>
</html>
