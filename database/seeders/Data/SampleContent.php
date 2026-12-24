<?php

namespace Database\Seeders\Data;

use Illuminate\Support\Str;

class SampleContent
{
    public static function heroSlides(): array
    {
        return [
            [
                'badge' => 'Terakreditasi Unggul • Tahun Akademik 2026/2027',
                'title' => 'Membangun Peradaban Ilmu Pengetahuan dan Akhlak Mulia',
                'description' => 'Universitas Islam Nusantara memadukan tradisi keilmuan Islam Nusantara yang moderat dengan riset modern untuk melahirkan cendekiawan berintegritas.',
                'image' => 'https://images.unsplash.com/photo-1562774053-701939374585?w=1200&h=800&fit=crop&q=80',
                'cta_label' => 'Jelajahi Program Studi',
                'cta_url' => '/program-studi',
                'secondary_label' => 'Lihat Jadwal Kajian',
                'secondary_url' => '/agenda-kajian',
                'sort_order' => 1,
            ],
            [
                'badge' => 'Kampus Hijau & Berwibawa',
                'title' => 'Lingkungan Belajar Teduh untuk Tumbuh dan Mengabdi',
                'description' => 'Masjid kampus, perpustakaan, dan ruang belajar yang asri mendukung perjalanan intelektual serta pembinaan karakter mahasiswa.',
                'image' => 'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=1200&h=800&fit=crop&q=80',
                'cta_label' => 'Lihat Fasilitas Kampus',
                'cta_url' => '/fasilitas',
                'secondary_label' => 'Tentang UNINUS',
                'secondary_url' => '/profil',
                'sort_order' => 2,
            ],
            [
                'badge' => 'Pengumuman Akademik',
                'title' => 'Penerimaan Mahasiswa Baru Gelombang 1 Telah Dibuka',
                'description' => 'Bergabunglah dengan keluarga besar Universitas Islam Nusantara dan raih masa depan gemilang bersama pendidikan berlandaskan nilai keislaman.',
                'image' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=1200&h=800&fit=crop&q=80',
                'cta_label' => 'Baca Berita Terbaru',
                'cta_url' => '/berita',
                'secondary_label' => 'Lihat Program Studi',
                'secondary_url' => '/program-studi',
                'sort_order' => 3,
            ],
        ];
    }

    public static function pages(): array
    {
        return [
            [
                'type' => 'sambutan',
                'slug' => 'sambutan-pimpinan',
                'title' => 'Sambutan Pimpinan',
                'excerpt' => 'Kami berkomitmen menghadirkan pendidikan tinggi yang memadukan keunggulan akademik, nilai-nilai keislaman Ahlussunnah wal Jamaah, dan kearifan lokal Nusantara.',
                'content' => "Assalamu'alaikum warahmatullahi wabarakatuh. Dengan penuh rasa syukur, Universitas Islam Nusantara terus berikhtiar menjadi rumah keilmuan yang menumbuhkan intelektualitas sekaligus kematangan akhlak.\n\nMelalui perpaduan kurikulum modern dan tradisi keilmuan pesantren, kami mengajak seluruh civitas akademika untuk berkarya, berkhidmat, dan memberi manfaat bagi umat, bangsa, dan peradaban.",
                'author_name' => 'Prof. Dr. KH. Ahmad Zainul Abidin, M.A.',
                'author_position' => 'Rektor Universitas Islam Nusantara',
                'image' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=600&h=750&fit=crop&q=80&face',
                'sort_order' => 1,
            ],
            [
                'type' => 'visi',
                'slug' => 'visi-uninus',
                'title' => 'Visi',
                'excerpt' => null,
                'content' => 'Menjadi perguruan tinggi Islam Nusantara yang unggul dalam keilmuan, berakar pada tradisi moderat, dan menginspirasi kemaslahatan umat berbasis akhlak mulia.',
                'author_name' => null,
                'author_position' => null,
                'image' => null,
                'sort_order' => 1,
            ],
            [
                'type' => 'misi',
                'slug' => 'misi-1-pendidikan-terintegrasi',
                'title' => 'Misi 1',
                'excerpt' => null,
                'content' => 'Menyelenggarakan pendidikan tinggi yang mengintegrasikan ilmu keislaman, sains, dan teknologi secara proporsional dan berdaya saing.',
                'author_name' => null,
                'author_position' => null,
                'image' => null,
                'sort_order' => 1,
            ],
            [
                'type' => 'misi',
                'slug' => 'misi-2-pembinaan-akhlak',
                'title' => 'Misi 2',
                'excerpt' => null,
                'content' => "Membina mahasiswa berakhlakul karimah, berwawasan kebangsaan, dan berkomitmen pada nilai rahmatan lil 'alamin.",
                'author_name' => null,
                'author_position' => null,
                'image' => null,
                'sort_order' => 2,
            ],
            [
                'type' => 'misi',
                'slug' => 'misi-3-kajian-turats-dan-riset',
                'title' => 'Misi 3',
                'excerpt' => null,
                'content' => 'Mengembangkan kajian turats Nusantara dan riset interdisipliner yang memberi solusi bagi kebutuhan masyarakat.',
                'author_name' => null,
                'author_position' => null,
                'image' => null,
                'sort_order' => 3,
            ],
            [
                'type' => 'misi',
                'slug' => 'misi-4-kemitraan-strategis',
                'title' => 'Misi 4',
                'excerpt' => null,
                'content' => 'Memperluas kemitraan strategis dengan lembaga keagamaan, pemerintah, dan dunia usaha di tingkat nasional maupun internasional.',
                'author_name' => null,
                'author_position' => null,
                'image' => null,
                'sort_order' => 4,
            ],
        ];
    }

    public static function studyPrograms(): array
    {
        $items = [
            ['Ilmu Al-Qur\'an dan Tafsir', 'Fakultas Ushuluddin', 'S1', 'Unggul', 'menu_book', 'Pendalaman metodologi tafsir klasik dan kontemporer berlandaskan tradisi pesantren Nusantara.'],
            ['Hukum Ekonomi Syariah', 'Fakultas Syariah', 'S1', 'Unggul', 'balance', 'Kajian hukum bisnis Islam, perbankan syariah, dan tata kelola lembaga keuangan umat.'],
            ['Pendidikan Agama Islam', 'Fakultas Tarbiyah', 'S1 & S2', 'Unggul', 'school', 'Menyiapkan pendidik profesional yang menguasai pedagogi modern dan nilai akhlakul karimah.'],
            ['Komunikasi dan Penyiaran Islam', 'Fakultas Dakwah', 'S1', 'Baik', 'podcasts', 'Strategi dakwah digital, jurnalisme santun, dan produksi media edukatif keislaman.'],
            ['Perbankan Syariah', 'Fakultas Ekonomi dan Bisnis Islam', 'S1', 'Baik', 'account_balance', 'Membekali mahasiswa dengan kompetensi keuangan syariah, manajemen risiko, dan literasi halal.'],
            ['Psikologi Islam', 'Fakultas Ushuluddin', 'S1', 'Baik', 'psychology', 'Integrasi psikologi modern dan nilai-nilai Islam untuk penguatan kesehatan mental umat.'],
        ];

        $programs = [];
        foreach ($items as $index => [$name, $faculty, $degree, $accreditation, $icon, $description]) {
            $programs[] = [
                'name' => $name,
                'slug' => Str::slug($name),
                'faculty' => $faculty,
                'degree' => $degree,
                'accreditation' => $accreditation,
                'description' => $description,
                'icon' => $icon,
                'image' => null,
                'sort_order' => $index + 1,
                'is_published' => true,
            ];
        }

        return $programs;
    }

    public static function facilities(): array
    {
        return [
            [
                'name' => 'Masjid Kampus Al-Hikmah',
                'slug' => 'masjid-kampus-al-hikmah',
                'description' => 'Pusat ibadah dan kajian keislaman berkapasitas 2.500 jamaah dengan arsitektur teduh yang menjadi jantung kehidupan spiritual kampus.',
                'icon' => 'mosque',
                'image' => 'https://images.unsplash.com/photo-1584551246679-0daf3d275d0f?w=1200&h=700&fit=crop&q=80',
                'sort_order' => 1,
            ],
            [
                'name' => 'Perpustakaan Ibnu Khaldun',
                'slug' => 'perpustakaan-ibnu-khaldun',
                'description' => 'Lebih dari 120.000 koleksi kitab turats, buku akademik, dan akses jurnal digital untuk mendukung riset civitas akademika.',
                'icon' => 'local_library',
                'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?w=1200&h=700&fit=crop&q=80',
                'sort_order' => 2,
            ],
            [
                'name' => "Ma'had & Asrama Mahasiswa",
                'slug' => 'mahad-dan-asrama-mahasiswa',
                'description' => 'Lingkungan pembinaan tahfidz, bahasa Arab-Inggris, dan karakter mahasiswa baru dengan suasana yang nyaman dan kondusif.',
                'icon' => 'apartment',
                'image' => 'https://images.unsplash.com/photo-1555854877-bab0e564b8d5?w=1200&h=700&fit=crop&q=80',
                'sort_order' => 3,
            ],
            [
                'name' => 'Laboratorium Riset Terpadu',
                'slug' => 'laboratorium-riset-terpadu',
                'description' => 'Fasilitas praktikum komputer, studio dakwah, dan laboratorium halal bersertifikat untuk mendukung inovasi dan penelitian.',
                'icon' => 'biotech',
                'image' => 'https://images.unsplash.com/photo-1532094349884-543bc11b234d?w=1200&h=700&fit=crop&q=80',
                'sort_order' => 4,
            ],
        ];
    }

    public static function siteLinks(): array
    {
        $sistem = [
            'SIAKAD (Sistem Informasi Akademik)',
            'E-Learning Nusantara (LMS)',
            'Perpustakaan Digital Ibnu Khaldun',
            'Repository Karya Ilmiah',
            'Penerimaan Mahasiswa Baru (PMB)',
        ];

        $links = [];
        foreach ($sistem as $index => $label) {
            $links[] = [
                'group_name' => 'sistem-informasi',
                'label' => $label,
                'url' => '#',
                'sort_order' => $index + 1,
            ];
        }

        $portal = [
            ['Berita Kampus', '/berita'],
            ['Pengumuman Resmi', '/pengumuman'],
            ['Agenda Kajian Kampus', '/agenda-kajian'],
            ['Direktori Program Studi', '/program-studi'],
            ['Portal Administrator', '/admin/login'],
        ];
        foreach ($portal as $index => [$label, $url]) {
            $links[] = [
                'group_name' => 'layanan-portal',
                'label' => $label,
                'url' => $url,
                'sort_order' => $index + 1,
            ];
        }

        return $links;
    }

    public static function berita(): array
    {
        return [
            [
                'slug' => 'wisuda-sarjana-dan-pascasarjana-angkatan-xlii',
                'category' => 'Akademik',
                'title' => 'Wisuda Sarjana dan Pascasarjana Angkatan XLII Kukuhkan 1.240 Lulusan',
                'excerpt' => 'Universitas Islam Nusantara menggelar wisuda ke-42 dengan pesan penguatan akhlak, kompetensi, dan khidmat bagi umat.',
                'content' => "Universitas Islam Nusantara menggelar Wisuda Sarjana dan Pascasarjana Angkatan XLII di Aula Utama Kampus pada Rabu, 18 Desember 2026. Sebanyak 1.240 wisudawan dan wisudawati dikukuhkan dalam suasana khidmat yang dihadiri oleh pimpinan universitas, dekan, dosen, serta keluarga wisudawan.\n\nDalam sambutannya, Rektor UNINUS menekankan pentingnya menjaga integritas keilmuan sekaligus memperkuat akhlakul karimah di tengah masyarakat. Lulusan diharapkan menjadi insan yang tidak hanya unggul secara profesional, tetapi juga membawa nilai rahmatan lil 'alamin dalam setiap kiprah.\n\nAcara wisuda juga diisi dengan pembacaan doa, prosesi pengukuhan, serta pemberian apresiasi kepada wisudawan berprestasi dari berbagai fakultas. UNINUS berkomitmen terus memperkuat kualitas pendidikan, penelitian, dan pengabdian kepada masyarakat.",
                'image' => 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?w=1200&h=700&fit=crop&q=80',
                'published_at' => '2026-12-18 09:00:00',
            ],
            [
                'slug' => 'mahasiswa-uninus-raih-medali-emas-mtq-nasional',
                'category' => 'Prestasi',
                'title' => 'Mahasiswa UNINUS Raih Medali Emas pada MTQ Mahasiswa Nasional',
                'excerpt' => 'Delegasi Fakultas Dakwah berhasil meraih juara umum cabang Hifzhil Qur\'an 20 juz pada ajang MTQ Mahasiswa Nasional 2026.',
                'content' => "Mahasiswa Universitas Islam Nusantara kembali mengharumkan nama kampus pada ajang Musabaqah Tilawatil Qur'an (MTQ) Mahasiswa Nasional 2026. Delegasi dari Fakultas Dakwah berhasil meraih medali emas pada cabang Hifzhil Qur'an 20 juz.\n\nPrestasi ini merupakan buah dari pembinaan intensif yang dilakukan oleh Ma'had Al-Hikmah bersama dosen pembimbing. Pihak universitas menyampaikan apresiasi dan berharap capaian ini memotivasi mahasiswa lain untuk terus mengembangkan potensi keislaman dan akademik secara seimbang.\n\nRektor menegaskan bahwa UNINUS akan terus mendukung program tahfidz dan pengembangan bakat mahasiswa sebagai bagian dari komitmen kampus dalam mencetak generasi Qur'ani.",
                'image' => 'https://images.unsplash.com/photo-1609599006353-e629aaabfeae?w=1200&h=700&fit=crop&q=80',
                'published_at' => '2026-12-12 10:00:00',
            ],
            [
                'slug' => 'kerja-sama-internasional-dengan-universitas-al-azhar',
                'category' => 'Akademik',
                'title' => 'UNINUS Jalin Kerja Sama Akademik dengan Universitas Al-Azhar Kairo',
                'excerpt' => 'Penandatanganan MoU mencakup pertukaran dosen, beasiswa lanjut studi, dan pengembangan riset keislaman moderat.',
                'content' => "Universitas Islam Nusantara resmi menandatangani nota kesepahaman (MoU) dengan Universitas Al-Azhar, Kairo, Mesir. Kerja sama ini meliputi pertukaran dosen, program beasiswa lanjut studi, serta kolaborasi riset keislaman moderat.\n\nPenandatanganan dilakukan oleh Rektor UNINUS bersama perwakilan Al-Azhar dalam sebuah seremoni yang berlangsung di kampus UNINUS. Kedua institusi sepakat untuk memperkuat jejaring akademik internasional dan membuka peluang bagi mahasiswa UNINUS untuk melanjutkan studi di Al-Azhar.\n\nKerja sama ini diharapkan memperkaya khazanah keilmuan dan memperkuat posisi UNINUS sebagai kampus Islam Nusantara yang berwawasan global.",
                'image' => 'https://images.unsplash.com/photo-1524178232363-1fb2b075b655?w=1200&h=700&fit=crop&q=80',
                'published_at' => '2026-12-05 08:30:00',
            ],
            [
                'slug' => 'pengabdian-masyarakat-pesantren-digital-di-cianjur',
                'category' => 'Pengabdian',
                'title' => 'Tim Dosen UNINUS Gelar Pengabdian Pesantren Digital di Cianjur',
                'excerpt' => 'Program pelatihan literasi digital bagi santri dan pengelola pesantren untuk memperkuat dakwah di era modern.',
                'content' => "Tim dosen Universitas Islam Nusantara melaksanakan program pengabdian kepada masyarakat bertema \"Pesantren Digital\" di Cianjur, Jawa Barat. Kegiatan ini melibatkan santri dan pengelola pesantren dalam pelatihan literasi digital, pembuatan konten dakwah, dan pengelolaan media sosial yang santun.\n\nProgram ini bertujuan membantu pesantren beradaptasi dengan perkembangan teknologi tanpa meninggalkan nilai-nilai kepesantrenan. Para peserta mendapatkan materi praktik langsung serta pendampingan pembuatan kanal dakwah digital.\n\nUNINUS berkomitmen menjadikan pengabdian masyarakat sebagai sarana nyata menghadirkan manfaat ilmu bagi umat.",
                'image' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?w=1200&h=700&fit=crop&q=80',
                'published_at' => '2026-11-28 13:00:00',
            ],
            [
                'slug' => 'seminar-nasional-ekonomi-syariah-inklusif',
                'category' => 'Akademik',
                'title' => 'Fakultas Syariah Selenggarakan Seminar Nasional Ekonomi Syariah Inklusif',
                'excerpt' => 'Seminar menghadirkan akademisi dan praktisi untuk membahas peran ekonomi syariah dalam pemberdayaan umat.',
                'content' => "Fakultas Syariah Universitas Islam Nusantara menyelenggarakan Seminar Nasional bertema \"Ekonomi Syariah Inklusif untuk Kemaslahatan Umat\". Kegiatan ini menghadirkan akademisi, praktisi perbankan syariah, dan pelaku UMKM.\n\nSeminar membahas strategi penguatan ekosistem halal, peran lembaga keuangan syariah, serta peluang ekonomi umat di era digital. Peserta yang hadir terdiri dari mahasiswa, dosen, dan masyarakat umum.\n\nMelalui kegiatan ini, UNINUS mendorong pengembangan kajian ekonomi syariah yang aplikatif dan berpihak pada pemberdayaan masyarakat.",
                'image' => 'https://images.unsplash.com/photo-1515187029135-18ee286d815b?w=1200&h=700&fit=crop&q=80',
                'published_at' => '2026-11-20 09:00:00',
            ],
            [
                'slug' => 'program-tahfidz-quran-mahasiswa-baru',
                'category' => 'Keislaman',
                'title' => 'UNINUS Luncurkan Program Tahfidz Al-Qur\'an bagi Mahasiswa Baru',
                'excerpt' => 'Program pembinaan tahfidz terpadu di Ma\'had Al-Hikmah untuk memperkuat karakter Qur\'ani mahasiswa.',
                'content' => "Universitas Islam Nusantara meluncurkan Program Tahfidz Al-Qur'an bagi mahasiswa baru sebagai bagian dari pembinaan karakter Qur'ani. Program ini berpusat di Ma'had Al-Hikmah dengan bimbingan musyrif dan ustadz berpengalaman.\n\nMahasiswa peserta program akan mengikuti setoran hafalan rutin, talaqqi, serta pembinaan adab dan akhlak. UNINUS menyediakan lingkungan asrama yang mendukung agar mahasiswa dapat menyeimbangkan hafalan dengan perkuliahan.\n\nProgram ini menjadi wujud komitmen UNINUS dalam mencetak lulusan yang berilmu, berakhlak, dan mencintai Al-Qur'an.",
                'image' => 'https://images.unsplash.com/photo-1585036156171-384164a8c675?w=1200&h=700&fit=crop&q=80',
                'published_at' => '2026-11-10 08:00:00',
            ],
        ];
    }

    public static function pengumuman(): array
    {
        return [
            [
                'slug' => 'jadwal-ujian-akhir-semester-genap-ta-2025-2026',
                'category' => 'Akademik',
                'title' => 'Jadwal Ujian Akhir Semester Genap TA 2025/2026',
                'excerpt' => 'Jadwal pelaksanaan ujian akhir semester genap beserta ketentuan kel peserta dan ruang ujian telah diumumkan.',
                'content' => "Bagi seluruh mahasiswa Universitas Islam Nusantara, jadwal Ujian Akhir Semester Genap Tahun Akademik 2025/2026 telah tersedia melalui SIAKAD masing-masing.\n\nMahasiswa diwajibkan memeriksa jadwal, ruang ujian, dan kel peserta paling lambat tiga hari sebelum pelaksanaan. Kewajiban membawa kartu mahasiswa dan mematuhi tata tertib ujian berlaku ketat.\n\nPertanyaan terkait jadwal dapat disampaikan kepada Bagian Akademik fakultas masing-masing atau melalui kanal layanan resmi universitas.",
                'published_at' => '2026-12-20 08:00:00',
            ],
            [
                'slug' => 'pendaftaran-wisuda-periode-maret-2027-dibuka',
                'category' => 'Akademik',
                'title' => 'Pendaftaran Wisuda Periode Maret 2027 Dibuka',
                'excerpt' => 'Calon wisudawan yang telah memenuhi persyaratan akademik dapat mengajukan pendaftaran wisuda secara daring.',
                'content' => "Universitas Islam Nusantara membuka pendaftaran Wisuda Periode Maret 2027 bagi mahasiswa yang telah memenuhi seluruh persyaratan akademik dan administrasi.\n\nPendaftaran dilakukan melalui SIAKAD dengan melengkapi data diri, berkas persyaratan, serta konfirmasi kehadiran. Informasi lebih lanjut dapat dibaca pada panduan yang terlampir di akun mahasiswa.\n\nPanitia menyarankan pengajuan dilakukan lebih awal untuk menghindari antrean verifikasi pada masa pendaftaran berakhir.",
                'published_at' => '2026-12-15 09:00:00',
            ],
            [
                'slug' => 'edaran-libur-hari-besar-dan-penyesuaian-layanan-siakad',
                'category' => 'Layanan Kampus',
                'title' => 'Edaran Libur Hari Besar dan Penyesuaian Layanan SIAKAD',
                'excerpt' => 'Layanan administrasi akademik menyesuaikan jadwal libur nasional. Akses SIAKAD tetap tersedia secara daring.',
                'content' => "Menindaklanjuti penetapan hari libur nasional, layanan administrasi akademik di kampus akan menyesuaikan jadwal operasional.\n\nAkses SIAKAD tetap dapat digunakan secara daring untuk pengisian KRS, preview jadwal, dan pemantauan nilai. Layanan tatap muka di kantor fakultas kembali beroperasi pada hari kerja berikutnya.\n\nDemikian edaran ini disampaikan agar civitas akademika dapat mengatur jadwal kegiatan dengan baik.",
                'published_at' => '2026-12-11 10:00:00',
            ],
            [
                'slug' => 'pendaftaran-kkn-tematik-gelombang-ii',
                'category' => 'Kemahasiswaan',
                'title' => 'Pendaftaran Kuliah Kerja Nyata (KKN) Tematik Gelombang II',
                'excerpt' => 'Mahasiswa semester VI dapat mendaftar KKN Tematik Gelombang II melalui sistem akademik.',
                'content' => "Biro Kemahasiswaan mengumumkan pembukaan pendaftaran Kuliah Kerja Nyata (KKN) Tematik Gelombang II bagi mahasiswa semester VI yang memenuhi syarat.\n\nPeserta diwajibkan mendaftar melalui sistem akademik, mengunggah surat persetujuan dosen pembimbing lapangan, serta mengikuti pembekalan sebelum pemberangkatan.\n\nInformasi kuota lokasi dan jadwal pembekalan dapat diakses pada laman resmi Biro Kemahasiswaan.",
                'published_at' => '2026-12-05 08:00:00',
            ],
            [
                'slug' => 'libur-maulid-nabi-muhammad-saw-1448-h',
                'category' => 'Keislaman',
                'title' => 'Libur Maulid Nabi Muhammad SAW 1448 H',
                'excerpt' => 'Peringatan Maulid Nabi Muhammad SAW dilaksanakan dengan kegiatan kajian dan doa bersama di Masjid Kampus Al-Hikmah.',
                'content' => "Universitas Islam Nusantara mengumumkan jadwal peringatan Maulid Nabi Muhammad SAW 1448 Hijriah. Seluruh aktivitas perkuliahan dan layanan administrasi diliburkan pada hari peringatan.\n\nKegiatan peringatan akan diisi dengan kajian sejarah dan akhlak Rasulullah SAW serta doa bersama di Masjid Kampus Al-Hikmah.\n\nSemoga peringatan ini memperkuat kecintaan dan keteladanan bagi seluruh civitas akademika.",
                'published_at' => '2026-12-10 09:00:00',
            ],
            [
                'slug' => 'pemeliharaan-sistem-siakad-terjadwal',
                'category' => 'Layanan Kampus',
                'title' => 'Pemeliharaan Sistem SIAKAD Terjadwal',
                'excerpt' => 'Layanan SIAKAD akan mengalami gangguan sementara selama pelaksanaan pemeliharaan berkala.',
                'content' => "Tim layanan teknologi informasi akan melaksanakan pemeliharaan berkala terhadap Sistem Informasi Akademik (SIAKAD).\n\nSelama masa pemeliharaan, pengisian KRS dan fitur administrasi tertentu tidak dapat diakses sementara. Mahasiswa disarankan menyelesaikan aktivitas penting sebelum jadwal pemeliharaan dimulai.\n\nMohon maaf atas ketidaknyamanan dan terima kasih atas pengertian seluruh civitas akademika.",
                'published_at' => '2026-12-08 07:30:00',
            ],
        ];
    }

    public static function religiousEvents(): array
    {
        return [
            [
                'slug' => 'kajian-rutin-tafsir-al-quran-nilai-keikhlasan',
                'category' => 'Kajian Rutin',
                'title' => 'Kajian Rutin Tafsir Al-Qur\'an: Nilai Keikhlasan dalam Al-Qur\'an',
                'speaker' => 'KH. Dr. Abdul Malik Karim, M.Ag.',
                'location' => 'Masjid Kampus Al-Hikmah',
                'starts_at' => '2027-01-02 09:00:00',
                'ends_at' => '2027-01-02 11:30:00',
                'description' => 'Kajian tafsir tematik mengenai keikhlasan niat dan pengamalannya dalam kehidupan sehari-hari bagi mahasiswa dan masyarakat umum.',
                'is_published' => true,
            ],
            [
                'slug' => 'kuliah-umum-islam-nusantara-dan-peradaban-digital',
                'category' => 'Kuliah Umum',
                'title' => 'Kuliah Umum: Islam Nusantara dan Peradaban Digital',
                'speaker' => 'Prof. Dr. Azyumardi Azra, M.Phil.',
                'location' => 'Aula Utama UNINUS',
                'starts_at' => '2027-01-05 08:00:00',
                'ends_at' => '2027-01-05 12:00:00',
                'description' => 'Diskusi mengenai peran tradisi keilmuan Islam Nusantara dalam menjawab tantangan peradaban digital dan literasi informasi.',
                'is_published' => true,
            ],
            [
                'slug' => 'tafsir-tematik-etika-kepemimpinan-dalam-al-quran',
                'category' => 'Tafsir & Hadis',
                'title' => 'Tafsir Tematik: Etika Kepemimpinan dalam Al-Qur\'an',
                'speaker' => 'Prof. Dr. KH. Ahmad Fauzi, M.Ag.',
                'location' => 'Masjid Kampus Al-Hikmah',
                'starts_at' => '2026-12-24 09:00:00',
                'ends_at' => '2026-12-24 11:30:00',
                'description' => 'Membahas prinsip amanah, keadilan, dan musyawarah dalam kepemimpinan Islam berdasarkan ayat-ayat tematik Al-Qur\'an serta relevansinya bagi mahasiswa.',
                'is_published' => true,
            ],
            [
                'slug' => 'kajian-ekonomi-syariah-dan-wakaf-produktif',
                'category' => 'Fiqih Muamalah',
                'title' => 'Kajian Ekonomi Syariah & Wakaf Produktif',
                'speaker' => 'Dr. Hj. Siti Rahmawati, M.E.I.',
                'location' => 'Auditorium Fakultas Syariah',
                'starts_at' => '2026-12-28 13:00:00',
                'ends_at' => '2026-12-28 15:00:00',
                'description' => 'Mengulas instrumen wakaf produktif modern untuk pemberdayaan ekonomi umat dan pembiayaan pendidikan tinggi Islam.',
                'is_published' => true,
            ],
            [
                'slug' => 'bedah-kitab-al-hikam-ketenangan-hati-penuntut-ilmu',
                'category' => 'Tasawuf & Akhlak',
                'title' => 'Bedah Kitab Al-Hikam: Ketenangan Hati Penuntut Ilmu',
                'speaker' => 'KH. M. Ridwanullah, Lc., M.A.',
                'location' => 'Serambi Utama Masjid Al-Hikmah',
                'starts_at' => '2027-01-04 08:30:00',
                'ends_at' => '2027-01-04 10:30:00',
                'description' => 'Kajian hikmah-hikmah Ibnu Athaillah As-Sakandari untuk menjaga keikhlasan niat dan keteduhan batin dalam menuntut ilmu.',
                'is_published' => true,
            ],
            [
                'slug' => 'islam-nusantara-dan-harmoni-kebudayaan-lokal',
                'category' => 'Pemikiran Islam',
                'title' => 'Islam Nusantara dan Harmoni Kebudayaan Lokal',
                'speaker' => 'Dr. H. Zainal Arifin, M.Hum.',
                'location' => 'Aula Pascasarjana Lantai 3',
                'starts_at' => '2027-01-15 10:00:00',
                'ends_at' => '2027-01-15 12:00:00',
                'description' => 'Diskusi sejarah dakwah Walisongo dan akulturasi budaya Nusantara dalam perspektif sejarah peradaban Islam.',
                'is_published' => true,
            ],
            [
                'slug' => 'syarah-hadis-arbain-nawawi-fondasi-amal',
                'category' => 'Tafsir & Hadis',
                'title' => 'Syarah Hadis Arba\'in Nawawi: Fondasi Amal',
                'speaker' => 'Ust. Dr. Muhamad Hasan, M.Ag.',
                'location' => 'Masjid Kampus Al-Hikmah',
                'starts_at' => '2027-02-06 09:00:00',
                'ends_at' => '2027-02-06 11:00:00',
                'description' => 'Penelaahan hadis-hadis pokok Imam Nawawi sebagai pijakan etika beribadah dan bermuamalah sehari-hari.',
                'is_published' => true,
            ],
            [
                'slug' => 'fikih-transaksi-digital-dan-keuangan-syariah-modern',
                'category' => 'Fiqih Muamalah',
                'title' => 'Fikih Transaksi Digital & Keuangan Syariah Modern',
                'speaker' => 'Dr. H. Lukman Hakim, M.H.',
                'location' => 'Ruang Seminar Fakultas Syariah',
                'starts_at' => '2027-02-19 13:30:00',
                'ends_at' => '2027-02-19 15:30:00',
                'description' => 'Analisis akad jual beli daring, dompet digital syariah, dan perlindungan konsumen menurut kaidah fikih.',
                'is_published' => true,
            ],
            [
                'slug' => 'majelis-ilmu-ramadan-1448-h',
                'category' => 'Kajian Rutin',
                'title' => 'Majelis Ilmu: Persiapan Spiritual Menyambut Ramadan 1448 H',
                'speaker' => 'KH. Dr. Abdul Malik Karim, M.Ag.',
                'location' => 'Masjid Kampus Al-Hikmah',
                'starts_at' => '2026-11-21 08:00:00',
                'ends_at' => '2026-11-21 10:00:00',
                'description' => 'Majelis ilmu yang telah lalu mengenai persiapan ibadah dan pembinaan spiritual menjelang bulan Ramadan.',
                'is_published' => true,
            ],
            [
                'slug' => 'draf-kajian-tasawuf-akhlak-mahasiswa',
                'category' => 'Tasawuf & Akhlak',
                'title' => 'Tasawuf dan Pembinaan Akhlak Mahasiswa',
                'speaker' => 'KH. M. Ridwanullah, Lc., M.A.',
                'location' => 'Aula Utama UNINUS',
                'starts_at' => '2027-03-06 09:00:00',
                'ends_at' => '2027-03-06 11:00:00',
                'description' => 'Draf agenda yang belum diterbitkan ke portal publik.',
                'is_published' => false,
            ],
        ];
    }
}
