<header x-data="{ open: false }" class="sticky top-0 z-50 bg-chrome-dark text-on-chrome-dark border-b-2 border-accent shadow-md">
    <div class="max-w-7xl mx-auto px-page-margin h-20 flex items-center justify-between gap-gutter-lg">
        <a href="{{ route('home') }}" class="flex items-center gap-gutter-md shrink-0">
            <svg class="w-10 h-10 shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                <rect x="2" y="2" width="36" height="36" rx="8" fill="#0F5132" stroke="#C9A227" stroke-width="1.5"></rect>
                <path d="M20 7l3.2 7.8L31 18l-7.8 3.2L20 29l-3.2-7.8L9 18l7.8-3.2z" stroke="#C9A227" stroke-width="1.5" fill="none"></path>
                <circle cx="20" cy="18" r="3" fill="#C9A227"></circle>
            </svg>
            <div class="flex flex-col">
                <span class="font-headline text-title-lg text-on-chrome-dark leading-tight">Universitas Islam Nusantara</span>
                <span class="text-label-sm text-accent">Berilmu • Berakhlak • Mengabdi</span>
            </div>
        </a>

        <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center gap-gutter-lg">
            <a href="{{ route('home') }}" class="py-gutter-xs text-label-lg transition-colors duration-150 {{ request()->routeIs('home') ? 'text-accent border-b-2 border-accent' : 'text-on-chrome-dark hover:text-accent' }}">Beranda</a>
            <a href="{{ route('profil') }}" class="py-gutter-xs text-label-lg transition-colors duration-150 {{ request()->routeIs('profil') ? 'text-accent border-b-2 border-accent' : 'text-on-chrome-dark hover:text-accent' }}">Profil</a>
            <a href="{{ route('berita.index') }}" class="py-gutter-xs text-label-lg transition-colors duration-150 {{ request()->routeIs('berita.*') ? 'text-accent border-b-2 border-accent' : 'text-on-chrome-dark hover:text-accent' }}">Berita</a>
            <a href="{{ route('agenda.index') }}" class="py-gutter-xs text-label-lg transition-colors duration-150 {{ request()->routeIs('agenda.*') ? 'text-accent border-b-2 border-accent' : 'text-on-chrome-dark hover:text-accent' }}">Agenda Kajian</a>
            <a href="{{ route('pengumuman.index') }}" class="py-gutter-xs text-label-lg transition-colors duration-150 {{ request()->routeIs('pengumuman.*') ? 'text-accent border-b-2 border-accent' : 'text-on-chrome-dark hover:text-accent' }}">Pengumuman</a>
            <a href="{{ route('program-studi') }}" class="py-gutter-xs text-label-lg transition-colors duration-150 {{ request()->routeIs('program-studi') ? 'text-accent border-b-2 border-accent' : 'text-on-chrome-dark hover:text-accent' }}">Program Studi</a>
            <a href="{{ route('fasilitas') }}" class="py-gutter-xs text-label-lg transition-colors duration-150 {{ request()->routeIs('fasilitas') ? 'text-accent border-b-2 border-accent' : 'text-on-chrome-dark hover:text-accent' }}">Fasilitas</a>
        </nav>

        <div class="flex items-center gap-gutter-sm shrink-0">
            <a href="{{ route('admin.login') }}" class="hidden sm:inline-flex items-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span class="text-label-md">Portal Admin</span>
            </a>
            <button type="button" @click="open = !open" class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded border border-outline-subtle/30 text-on-chrome-dark hover:text-accent hover:border-accent transition-colors duration-150" :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Buka menu navigasi">
                <span class="material-symbols-outlined text-title-lg" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
            </button>
        </div>
    </div>

    <div id="mobile-nav" x-cloak x-show="open" x-transition.origin.top class="lg:hidden border-t border-primary/40 bg-chrome-dark">
        <nav aria-label="Navigasi Mobile" class="max-w-7xl mx-auto px-page-margin py-gutter-md flex flex-col gap-gutter-xs">
            <a href="{{ route('home') }}" class="px-gutter-sm py-gutter-sm rounded text-label-lg {{ request()->routeIs('home') ? 'bg-primary text-accent' : 'text-on-chrome-dark hover:bg-primary/40 hover:text-accent' }}">Beranda</a>
            <a href="{{ route('profil') }}" class="px-gutter-sm py-gutter-sm rounded text-label-lg {{ request()->routeIs('profil') ? 'bg-primary text-accent' : 'text-on-chrome-dark hover:bg-primary/40 hover:text-accent' }}">Profil</a>
            <a href="{{ route('berita.index') }}" class="px-gutter-sm py-gutter-sm rounded text-label-lg {{ request()->routeIs('berita.*') ? 'bg-primary text-accent' : 'text-on-chrome-dark hover:bg-primary/40 hover:text-accent' }}">Berita</a>
            <a href="{{ route('agenda.index') }}" class="px-gutter-sm py-gutter-sm rounded text-label-lg {{ request()->routeIs('agenda.*') ? 'bg-primary text-accent' : 'text-on-chrome-dark hover:bg-primary/40 hover:text-accent' }}">Agenda Kajian</a>
            <a href="{{ route('pengumuman.index') }}" class="px-gutter-sm py-gutter-sm rounded text-label-lg {{ request()->routeIs('pengumuman.*') ? 'bg-primary text-accent' : 'text-on-chrome-dark hover:bg-primary/40 hover:text-accent' }}">Pengumuman</a>
            <a href="{{ route('program-studi') }}" class="px-gutter-sm py-gutter-sm rounded text-label-lg {{ request()->routeIs('program-studi') ? 'bg-primary text-accent' : 'text-on-chrome-dark hover:bg-primary/40 hover:text-accent' }}">Program Studi</a>
            <a href="{{ route('fasilitas') }}" class="px-gutter-sm py-gutter-sm rounded text-label-lg {{ request()->routeIs('fasilitas') ? 'bg-primary text-accent' : 'text-on-chrome-dark hover:bg-primary/40 hover:text-accent' }}">Fasilitas</a>
            <a href="{{ route('admin.login') }}" class="sm:hidden mt-gutter-xs inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-gutter-sm rounded bg-accent text-on-accent font-label hover:opacity-90 transition-colors duration-150">
                <span class="material-symbols-outlined text-title-md" aria-hidden="true">admin_panel_settings</span>
                <span class="text-label-md">Portal Admin</span>
            </a>
        </nav>
    </div>
</header>
