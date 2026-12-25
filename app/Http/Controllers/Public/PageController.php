<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\ReligiousEvent;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $slides = HeroSlide::published()->ordered()->get();

        // Fallback ke data statis jika tidak ada slide di DB (seperti sebelum Tahap 3)
        if ($slides->isEmpty()) {
            $slides = [
                [
                    'badge' => 'Terakreditasi Unggul • Tahun Akademik 2026/2027',
                    'title' => 'Membangun Peradaban Ilmu Pengetahuan dan Akhlak Mulia',
                    'description' => 'Universitas Islam Nusantara memadukan tradisi keilmuan Islam Nusantara yang moderat dengan riset modern untuk melahirkan cendekiawan berintegritas.',
                    'image' => '',
                    'primaryCta' => ['label' => 'Jelajahi Program Studi', 'url' => route('program-studi')],
                    'secondary_label' => 'Lihat Jadwal Kajian',
                    'secondary_url' => '/agenda-kajian',
                    'sort_order' => 1,
                ],
                [
                    'badge' => 'Kampus Hijau & Berwibawa',
                    'title' => 'Lingkungan Belajar Teduh untuk Tumbuh dan Mengabdi',
                    'description' => 'Masjid kampus, perpustakaan, dan ruang belajar yang asri mendukung perjalanan intelektual serta pembinaan karakter mahasiswa.',
                    'image' => '',
                    'primaryCta' => ['label' => 'Lihat Fasilitas Kampus', 'url' => route('fasilitas')],
                    'secondary_label' => 'Tentang UNINUS',
                    'secondary_url' => '/profil',
                    'sort_order' => 2,
                ],
                [
                    'badge' => 'Pengumuman Akademik',
                    'title' => 'Penerimaan Mahasiswa Baru Gelombang 1 Telah Dibuka',
                    'description' => 'Bergabunglah dengan keluarga besar Universitas Islam Nusantara dan raih masa depan gemilang bersama pendidikan berlandaskan nilai keislaman.',
                    'image' => '',
                    'primaryCta' => ['label' => 'Baca Berita Terbaru', 'url' => route('berita.index')],
                    'secondary_label' => 'Lihat Program Studi',
                    'secondary_url' => '/program-studi',
                    'sort_order' => 3,
                ],
            ];
        }

        $sambutan = Page::ofType(Page::TYPE_SAMBUTAN)->published()->first();

        $agendaTerdekat = ReligiousEvent::published()
            ->upcoming()
            ->orderedByStart()
            ->take(2)
            ->get();

        $beritaTerbaru = Post::ofType(Post::TYPE_BERITA)
            ->published()
            ->orderedByDate()
            ->take(2)
            ->get();

        $pengumuman = Post::ofType(Post::TYPE_PENGUMUMAN)->published()->orderedByDate()->take(4)->get();

        return view('home', ['slides' => $slides, 'sambutan' => $sambutan, 'beritaTerbaru' => $beritaTerbaru, 'pengumuman' => $pengumuman, 'agendaTerdekat' => $agendaTerdekat, 'heroSlideCount' => collect($slides)->count()]);
    }

    public function profil()
    {
        $page = Page::ofType('profil')->published()->first();

        $visi = $page ? $page->content : 'Menjadi perguruan tinggi Islam Nusantara yang unggul dalam keilmuan, berakar pada tradisi moderat, dan menginspirasi kemaslahatan umat berbasis akhlak mulia.';

        $misi = [
            'Menyelenggarakan pendidikan tinggi yang mengintegrasikan ilmu keislaman, sains, dan teknologi secara proporsional dan berdaya saing.',
            'Membina mahasiswa berakhlakul karimah, berwawasan kebangsaan, dan berkomitmen pada nilai rahmatan lil \'alamin.',
            'Mengembangkan kajian turats Nusantara dan riset interdisipliner yang memberi solusi bagi kebutuhan masyarakat.',
            'Memperluas kemitraan strategis dengan lembaga keagamaan, pemerintah, dan dunia usaha di tingkat nasional maupun internasional.',
        ];

        $nilai = [
            ['ikon' => 'lightbulb', 'judul' => 'Berilmu', 'deskripsi' => 'Mengembangkan keunggulan intelektual yang berlandaskan nilai-nilai keislaman dan kearifan Nusantara.'],
            ['ikon' => 'volunteer_activism', 'judul' => 'Berakhlak', 'deskripsi' => 'Membentuk pribadi yang santun, jujur, dan berintegritas dalam setiap langkah pengabdian.'],
            ['ikon' => 'diversity_3', 'judul' => 'Mengabdi', 'deskripsi' => 'Menghadirkan manfaat nyata bagi umat, bangsa, dan peradaban melalui ilmu dan amal.'],
        ];

        return view('profil', compact('visi', 'misi', 'nilai'));
    }

    public function programStudi()
    {
        $programStudi = StudyProgram::published()->ordered()->get();

        return view('program-studi', compact('programStudi'));
    }

    public function fasilitas()
    {
        $fasilitas = Facility::published()->ordered()->get();

        return view('fasilitas', compact('fasilitas'));
    }
}