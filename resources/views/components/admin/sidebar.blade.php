@php
    $isAdmin = auth()->user()->isAdmin();
    $editorLinks = [
        ['route' => 'admin.dashboard', 'label' => 'Ringkasan', 'icon' => 'dashboard', 'pattern' => 'admin.dashboard'],
        ['route' => 'admin.agenda.index', 'label' => 'Kelola Agenda Kajian', 'icon' => 'event_note', 'pattern' => 'admin.agenda.*'],
        ['route' => 'admin.posts.index', 'params' => ['type' => 'berita'], 'label' => 'Kelola Berita', 'icon' => 'newspaper', 'pattern' => 'admin.posts.*', 'active_type' => 'berita'],
        ['route' => 'admin.posts.index', 'params' => ['type' => 'pengumuman'], 'label' => 'Kelola Pengumuman', 'icon' => 'campaign', 'pattern' => 'admin.posts.*', 'active_type' => 'pengumuman'],
    ];
    $adminLinks = [
        ['route' => 'admin.prodi-fasilitas', 'label' => 'Prodi & Fasilitas', 'icon' => 'school'],
        ['route' => 'admin.konten-portal', 'label' => 'Konten Portal', 'icon' => 'settings'],
        ['route' => 'admin.users.index', 'label' => 'Kelola Pengguna', 'icon' => 'group'],
    ];
@endphp

<aside
    x-cloak
    :class="sidebarOpen ? 'fixed inset-y-0 left-0 z-40 translate-x-0' : 'fixed inset-y-0 left-0 z-40 -translate-x-full lg:static lg:translate-x-0'"
    class="w-64 min-h-screen bg-chrome-dark text-on-chrome-dark border-r border-primary flex flex-col justify-between shrink-0 transition-transform duration-150 lg:transition-none"
>
    <div class="flex flex-col">
        <div class="p-gutter-lg border-b border-primary flex items-center justify-between gap-gutter-sm">
            <div class="flex items-center gap-gutter-sm">
                <svg class="w-9 h-9 shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                    <rect x="2" y="2" width="36" height="36" rx="8" fill="#0F5132" stroke="#C9A227" stroke-width="1.5"></rect>
                    <path d="M20 7l3.2 7.8L31 18l-7.8 3.2L20 29l-3.2-7.8L9 18l7.8-3.2z" stroke="#C9A227" stroke-width="1.5" fill="none"></path>
                    <circle cx="20" cy="18" r="3" fill="#C9A227"></circle>
                </svg>
                <div>
                    <p class="font-headline text-title-md text-on-chrome-dark leading-tight">Panel Admin</p>
                    <p class="text-label-sm text-accent">UNINUS Portal</p>
                </div>
            </div>
            <button type="button" x-on:click="sidebarOpen = false" class="lg:hidden text-on-chrome-dark" aria-label="Tutup menu admin">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">close</span>
            </button>
        </div>

        <nav aria-label="Menu Admin" class="p-gutter-md flex flex-col gap-gutter-xs">
            <p class="px-gutter-md pb-gutter-xs text-label-sm text-on-chrome-dark opacity-70">Menu Editor</p>
            @foreach($editorLinks as $link)
                @php
                    $active = request()->routeIs($link['pattern'])
                        && (! isset($link['active_type']) || request()->route('type') === $link['active_type']);
                @endphp
                <a href="{{ route($link['route'], $link['params'] ?? []) }}"
                   class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-md transition-colors {{ $active ? 'bg-primary text-on-primary border-l-4 border-accent' : 'text-on-chrome-dark hover:bg-primary-dark hover:text-accent' }}">
                    <span class="material-symbols-outlined text-title-md {{ $active ? 'text-accent' : '' }}" aria-hidden="true">{{ $link['icon'] }}</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach

            <div class="my-gutter-xs border-t border-primary"></div>
            <p class="px-gutter-md pb-gutter-xs text-label-sm text-on-chrome-dark opacity-70">Khusus Admin</p>
            @foreach($adminLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded font-label text-label-md transition-colors {{ request()->routeIs($link['route']) ? 'bg-primary text-on-primary border-l-4 border-accent' : ($isAdmin ? 'text-on-chrome-dark hover:bg-primary-dark hover:text-accent' : 'bg-primary-dark text-on-chrome-dark border border-accent/40') }}">
                    <span class="material-symbols-outlined text-title-md {{ $isAdmin ? '' : 'text-accent' }}" aria-hidden="true">{{ $link['icon'] }}</span>
                    <span>{{ $link['label'] }}</span>
                    @unless($isAdmin)
                        <span class="ml-auto px-gutter-xs py-0.5 rounded bg-error-container text-error text-label-sm">403</span>
                    @endunless
                </a>
            @endforeach
        </nav>
    </div>

    <div class="p-gutter-md border-t border-primary flex flex-col gap-gutter-xs">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-on-chrome-dark hover:bg-primary-dark text-body-sm transition-colors">
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">open_in_new</span>
            <span>Lihat Portal Publik</span>
        </a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="w-full flex items-center gap-gutter-sm px-gutter-md py-gutter-sm rounded text-accent hover:bg-primary-dark text-body-sm transition-colors">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">logout</span>
                <span>Keluar</span>
            </button>
        </form>
    </div>
</aside>
