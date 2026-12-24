<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin') — Universitas Islam Nusantara</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Crimson+Pro:wght@600;700&family=PT+Sans:wght@400;700&family=Spline+Sans+Mono:wght@500&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex bg-surface-cream text-on-surface font-body" x-data="{ sidebarOpen: false }">
    <div x-cloak x-show="sidebarOpen" x-on:click="sidebarOpen = false" class="fixed inset-0 bg-chrome-dark/60 z-30 lg:hidden" aria-hidden="true"></div>

    <x-admin.sidebar />

    <div class="flex-1 flex flex-col min-w-0">
        <header class="bg-surface border-b border-outline-subtle px-page-margin h-16 flex items-center justify-between gap-gutter-md sticky top-0 z-20">
            <div class="flex items-center gap-gutter-sm min-w-0">
                <button type="button" x-on:click="sidebarOpen = !sidebarOpen" class="lg:hidden p-gutter-xs rounded text-primary hover:bg-primary-container" aria-label="Buka menu admin">
                    <span class="material-symbols-outlined text-title-lg" aria-hidden="true">menu</span>
                </button>
                <h1 class="font-headline text-headline-sm text-primary truncate">@yield('page_title', 'Panel Admin')</h1>
            </div>

            <div class="flex items-center gap-gutter-md shrink-0">
                @hasSection('header_action')
                    @yield('header_action')
                @endif
                <div class="flex items-center gap-gutter-sm pl-gutter-md border-l border-outline-subtle">
                    <div class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-label text-label-md uppercase">
                        {{ implode('', array_map(fn ($part) => $part[0] ?? '', array_slice(explode(' ', auth()->user()->name), 0, 2))) }}
                    </div>
                    <div class="hidden sm:block">
                        <p class="text-label-md text-on-surface leading-tight">{{ auth()->user()->name }}</p>
                        <p class="text-body-sm text-on-surface-variant leading-tight">Peran: {{ ucfirst(auth()->user()->role) }}</p>
                    </div>
                </div>
            </div>
        </header>

        @if(session('status'))
            <div class="px-page-margin pt-gutter-md" role="status">
                <div class="bg-primary-container border border-primary/20 text-on-primary-container rounded px-gutter-md py-gutter-sm flex items-center gap-gutter-sm text-body-md">
                    <span class="material-symbols-outlined text-title-md" aria-hidden="true">check_circle</span>
                    <span>{{ session('status') }}</span>
                </div>
            </div>
        @endif

        <main class="flex-1 p-page-margin">
            @yield('content')
        </main>
    </div>
</body>
</html>
