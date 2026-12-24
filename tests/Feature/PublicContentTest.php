<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\ReligiousEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengumuman_dan_berita_menampilkan_konten_terbit_saja_dengan_paginasi(): void
    {
        Post::create([
            'type' => Post::TYPE_PENGUMUMAN,
            'title' => 'Pengumuman Ujian',
            'slug' => 'pengumuman-ujian',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan ujian.',
            'content' => 'Isi lengkap pengumuman ujian.',
            'published_at' => now(),
            'is_published' => true,
        ]);

        Post::create([
            'type' => Post::TYPE_PENGUMUMAN,
            'title' => 'Pengumuman Draf',
            'slug' => 'pengumuman-draf',
            'category' => 'Akademik',
            'excerpt' => 'Draf.',
            'content' => 'Belum diterbitkan.',
            'is_published' => false,
        ]);

        Post::create([
            'type' => Post::TYPE_BERITA,
            'title' => 'Berita Wisuda',
            'slug' => 'berita-wisuda',
            'category' => 'Akademik',
            'excerpt' => 'Ringkasan wisuda.',
            'content' => 'Isi lengkap berita wisuda.',
            'published_at' => now(),
            'is_published' => true,
        ]);

        $this->get(route('pengumuman.index'))
            ->assertOk()
            ->assertSee('Pengumuman Ujian')
            ->assertDontSee('Pengumuman Draf')
            ->assertDontSee('Berita Wisuda');

        $this->get(route('pengumuman.show', 'pengumuman-ujian'))
            ->assertOk()
            ->assertSee('Isi lengkap pengumuman ujian.');

        $this->get(route('pengumuman.show', 'pengumuman-draf'))->assertNotFound();

        $this->get(route('berita.index'))
            ->assertOk()
            ->assertSee('Berita Wisuda')
            ->assertDontSee('Pengumuman Ujian');
    }

    public function test_beranda_menghubungkan_pengumuman_dan_agenda_ke_halaman_detail(): void
    {
        $pengumuman = Post::create([
            'type' => Post::TYPE_PENGUMUMAN,
            'title' => 'Jadwal Libur Kampus',
            'slug' => 'jadwal-libur-kampus',
            'category' => 'Layanan Kampus',
            'excerpt' => 'Ringkasan libur.',
            'content' => 'Isi pengumuman libur.',
            'published_at' => now(),
            'is_published' => true,
        ]);

        $event = ReligiousEvent::create([
            'title' => 'Kajian Tafsir Akhir Pekan',
            'slug' => 'kajian-tafsir-akhir-pekan',
            'category' => 'Kajian Rutin',
            'speaker' => 'KH. Ahmad',
            'location' => 'Masjid Kampus',
            'starts_at' => now()->addDays(5)->setTime(9, 0),
            'ends_at' => now()->addDays(5)->setTime(11, 0),
            'description' => 'Kajian tafsir tematik.',
            'is_published' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee(route('pengumuman.show', $pengumuman->slug))
            ->assertSee(route('agenda.show', $event->slug))
            ->assertSee(route('agenda.index'))
            ->assertSee(route('pengumuman.index'));
    }
}
