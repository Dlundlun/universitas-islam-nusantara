<?php

namespace Tests\Feature;

use App\Models\ReligiousEvent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicAgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_agenda_index_menampilkan_agenda_terbit_urut_terdekat_dan_memisahkan_agenda_lewat(): void
    {
        $lewat = ReligiousEvent::create([
            'title' => 'Kajian Lalu',
            'slug' => 'kajian-lalu',
            'category' => 'Kajian Rutin',
            'speaker' => 'Ust. A',
            'location' => 'Masjid',
            'starts_at' => now()->subDays(10)->setTime(9, 0),
            'ends_at' => now()->subDays(10)->setTime(11, 0),
            'description' => 'Deskripsi kajian lalu.',
            'is_published' => true,
        ]);

        $terdekat = ReligiousEvent::create([
            'title' => 'Kajian Terdekat',
            'slug' => 'kajian-terdekat',
            'category' => 'Tafsir & Hadis',
            'speaker' => 'Ust. B',
            'location' => 'Aula',
            'starts_at' => now()->addDays(2)->setTime(9, 0),
            'ends_at' => now()->addDays(2)->setTime(11, 0),
            'description' => 'Deskripsi kajian terdekat.',
            'is_published' => true,
        ]);

        ReligiousEvent::create([
            'title' => 'Kajian Draf',
            'slug' => 'kajian-draf',
            'category' => 'Kajian Rutin',
            'speaker' => 'Ust. C',
            'location' => 'Aula',
            'starts_at' => now()->addDays(1)->setTime(9, 0),
            'ends_at' => now()->addDays(1)->setTime(11, 0),
            'description' => 'Belum terbit.',
            'is_published' => false,
        ]);

        $response = $this->get(route('agenda.index'));

        $response->assertOk()
            ->assertSee('Kajian Terdekat')
            ->assertSee('Agenda yang Telah Lewat')
            ->assertSee('Kajian Lalu')
            ->assertDontSee('Kajian Draf');

        $this->assertSame(
            [$terdekat->id],
            $response->viewData('agenda')->pluck('id')->all()
        );
        $this->assertSame(
            [$lewat->id],
            $response->viewData('agendaLewat')->pluck('id')->all()
        );
    }

    public function test_agenda_dapat_difilter_berdasarkan_kategori_dan_bulan(): void
    {
        ReligiousEvent::create([
            'title' => 'Kajian Januari',
            'slug' => 'kajian-januari',
            'category' => 'Kajian Rutin',
            'speaker' => 'Ust. A',
            'location' => 'Masjid',
            'starts_at' => '2027-01-10 09:00:00',
            'ends_at' => '2027-01-10 11:00:00',
            'description' => 'Kajian bulan Januari.',
            'is_published' => true,
        ]);

        ReligiousEvent::create([
            'title' => 'Kajian Februari',
            'slug' => 'kajian-februari',
            'category' => 'Tasawuf & Akhlak',
            'speaker' => 'Ust. B',
            'location' => 'Aula',
            'starts_at' => '2027-02-10 09:00:00',
            'ends_at' => '2027-02-10 11:00:00',
            'description' => 'Kajian bulan Februari.',
            'is_published' => true,
        ]);

        $this->get(route('agenda.index', ['kategori' => 'Kajian Rutin']))
            ->assertOk()
            ->assertSee('Kajian Januari')
            ->assertDontSee('Kajian Februari');

        $this->get(route('agenda.index', ['bulan' => '2027-02']))
            ->assertOk()
            ->assertSee('Kajian Februari')
            ->assertDontSee('Kajian Januari');

        $this->get(route('agenda.index', ['bulan' => '2027-13']))
            ->assertSessionHasErrors('bulan');
    }

    public function test_agenda_terbit_punya_halaman_detail_dan_draf_tidak_dapat_diakses(): void
    {
        $event = ReligiousEvent::create([
            'title' => 'Bedah Kitab Al-Hikam',
            'slug' => 'bedah-kitab-al-hikam',
            'category' => 'Tasawuf & Akhlak',
            'speaker' => 'KH. Ridwanullah',
            'location' => 'Masjid Al-Hikmah',
            'starts_at' => now()->addDays(3)->setTime(8, 30),
            'ends_at' => now()->addDays(3)->setTime(10, 30),
            'description' => 'Membahas hikmah Ibnu Athaillah.',
            'is_published' => true,
        ]);

        ReligiousEvent::create([
            'title' => 'Agenda Draf Rahasia',
            'slug' => 'agenda-draf-rahasia',
            'category' => 'Kajian Rutin',
            'speaker' => 'Ust. C',
            'location' => 'Aula',
            'starts_at' => now()->addDays(4)->setTime(8, 30),
            'ends_at' => now()->addDays(4)->setTime(10, 30),
            'description' => 'Draf.',
            'is_published' => false,
        ]);

        $this->get(route('agenda.show', $event->slug))
            ->assertOk()
            ->assertSee('Bedah Kitab Al-Hikam')
            ->assertSee('KH. Ridwanullah');

        $this->get(route('agenda.show', 'agenda-draf-rahasia'))->assertNotFound();
    }
}
