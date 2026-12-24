<?php

namespace Tests\Feature;

use App\Models\ReligiousEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAgendaCrudTest extends TestCase
{
    use RefreshDatabase;

    private function actingAsAdmin(): User
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        return $admin;
    }

    public function test_admin_dapat_membuat_mengubah_dan_menghapus_agenda_kajian(): void
    {
        $this->actingAsAdmin();

        $payload = [
            'title' => 'Kajian Fikih Muamalah',
            'category' => 'Fiqih Muamalah',
            'speaker' => 'Dr. H. Lukman Hakim',
            'location' => 'Aula Utama',
            'starts_at' => '2027-04-10T09:00',
            'ends_at' => '2027-04-10T11:00',
            'description' => 'Membahas akad transaksi digital.',
            'is_published' => 1,
        ];

        $this->post(route('admin.agenda.store'), $payload)
            ->assertRedirect(route('admin.agenda.index'))
            ->assertSessionHas('status');

        $agenda = ReligiousEvent::where('slug', 'kajian-fikih-muamalah')->firstOrFail();
        $this->assertTrue($agenda->is_published);
        $this->assertSame('2027-04-10 09:00:00', $agenda->starts_at->format('Y-m-d H:i:s'));

        $this->get(route('agenda.show', $agenda->slug))->assertOk()->assertSee('Kajian Fikih Muamalah');

        $this->put(route('admin.agenda.update', $agenda), array_merge($payload, [
            'title' => 'Kajian Fikih Muamalah Edisi Revisi',
            'is_published' => 0,
        ]))->assertRedirect(route('admin.agenda.index'));

        $agenda->refresh();
        $this->assertSame('Kajian Fikih Muamalah Edisi Revisi', $agenda->title);
        $this->assertFalse($agenda->is_published);
        $this->assertEquals('kajian-fikih-muamalah', $agenda->slug);
        $this->get(route('agenda.show', $agenda->slug))->assertNotFound();

        $this->delete(route('admin.agenda.destroy', $agenda))
            ->assertRedirect(route('admin.agenda.index'));
        $this->assertDatabaseMissing('religious_events', ['id' => $agenda->id]);
    }

    public function test_validasi_agenda_menolak_waktu_selesai_sebelum_mulai_dan_slug_duplikat(): void
    {
        $this->actingAsAdmin();

        ReligiousEvent::create([
            'title' => 'Agenda Pertama',
            'slug' => 'agenda-pertama',
            'category' => 'Kajian Rutin',
            'speaker' => 'Ust. A',
            'location' => 'Masjid',
            'starts_at' => '2027-05-01 09:00:00',
            'ends_at' => '2027-05-01 11:00:00',
            'description' => 'Deskripsi.',
            'is_published' => true,
        ]);

        $this->post(route('admin.agenda.store'), [
            'title' => 'Agenda Salah Waktu',
            'category' => 'Kajian Rutin',
            'speaker' => 'Ust. B',
            'location' => 'Aula',
            'starts_at' => '2027-05-01T11:00',
            'ends_at' => '2027-05-01T09:00',
            'description' => 'Deskripsi.',
            'is_published' => 1,
        ])->assertSessionHasErrors('ends_at');

        $this->post(route('admin.agenda.store'), [
            'title' => 'Agenda Pertama',
            'slug' => 'agenda-pertama',
            'category' => 'Kajian Rutin',
            'speaker' => 'Ust. B',
            'location' => 'Aula',
            'starts_at' => '2027-05-02T09:00',
            'ends_at' => '2027-05-02T11:00',
            'description' => 'Deskripsi.',
            'is_published' => 1,
        ])->assertSessionHasErrors('slug');
    }
}
