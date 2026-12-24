<footer class="relative bg-chrome-dark text-on-chrome-dark border-t-2 border-accent overflow-hidden">
    <div class="geo-pattern absolute inset-0 pointer-events-none" aria-hidden="true"></div>
    <div class="relative max-w-7xl mx-auto px-page-margin py-section">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-gutter-xl pb-gutter-xl border-b border-primary">
            <div class="md:col-span-5 flex flex-col gap-gutter-md">
                <div class="flex items-center gap-gutter-md">
                    <svg class="w-10 h-10 shrink-0" viewBox="0 0 40 40" fill="none" aria-hidden="true">
                        <rect x="2" y="2" width="36" height="36" rx="8" fill="#0F5132" stroke="#C9A227" stroke-width="1.5"></rect>
                        <path d="M20 7l3.2 7.8L31 18l-7.8 3.2L20 29l-3.2-7.8L9 18l7.8-3.2z" stroke="#C9A227" stroke-width="1.5" fill="none"></path>
                        <circle cx="20" cy="18" r="3" fill="#C9A227"></circle>
                    </svg>
                    <div>
                        <p class="font-headline text-title-lg text-on-chrome-dark">Universitas Islam Nusantara</p>
                        <p class="text-label-sm text-accent">Kampus Hijau Berwibawa</p>
                    </div>
                </div>
                <p class="text-body-sm text-on-chrome-dark max-w-sm">
                    Jl. Soekarno-Hatta No. 530, Sekejati, Kec. Buahbatu, Kota Bandung, Jawa Barat 40286
                </p>
                <p class="text-body-sm text-on-chrome-dark tabular-nums">
                    Telp: (022) 750-9655 • Email: humas@uninus.ac.id
                </p>
            </div>

            <div class="md:col-span-4 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-accent">Tautan Sistem Informasi</h3>
                <ul class="flex flex-col gap-gutter-xs text-body-sm">
                    <li><a href="#" class="hover:text-accent transition-colors duration-150">SIAKAD (Sistem Informasi Akademik)</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-150">E-Learning Nusantara (LMS)</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-150">Perpustakaan Digital Ibnu Khaldun</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-150">Repository Karya Ilmiah</a></li>
                    <li><a href="#" class="hover:text-accent transition-colors duration-150">Penerimaan Mahasiswa Baru (PMB)</a></li>
                </ul>
            </div>

            <div class="md:col-span-3 flex flex-col gap-gutter-sm">
                <h3 class="font-title text-title-md text-accent">Layanan Portal</h3>
                <ul class="flex flex-col gap-gutter-xs text-body-sm">
                    <li><a href="{{ route('berita.index') }}" class="hover:text-accent transition-colors duration-150">Berita Kampus</a></li>
                    <li><a href="{{ route('pengumuman.index') }}" class="hover:text-accent transition-colors duration-150">Pengumuman Resmi</a></li>
                    <li><a href="{{ route('agenda.index') }}" class="hover:text-accent transition-colors duration-150">Agenda Kajian Kampus</a></li>
                    <li><a href="{{ route('program-studi') }}" class="hover:text-accent transition-colors duration-150">Direktori Program Studi</a></li>
                    <li><a href="{{ route('admin.login') }}" class="hover:text-accent transition-colors duration-150">Portal Administrator</a></li>
                </ul>
            </div>
        </div>

        <div class="pt-gutter-lg flex flex-wrap items-center justify-between gap-gutter-md text-body-sm">
            <span>© {{ date('Y') }} Universitas Islam Nusantara. Hak Cipta Dilindungi.</span>
            <span class="text-label-sm text-accent">Berilmu • Berakhlak • Mengabdi</span>
        </div>
    </div>
</footer>
