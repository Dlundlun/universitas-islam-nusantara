<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\ReligiousEvent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_tamu_tidak_dapat_mengakses_portal_admin(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.agenda.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.users.index'))->assertRedirect(route('admin.login'));
    }

    public function test_login_menolak_kredensial_salah_dan_menerima_admin(): void
    {
        User::factory()->admin()->create([
            'email' => 'admin@uninus.test',
            'password' => Hash::make('Rahasia123!'),
        ]);

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@uninus.test',
            'password' => 'salah',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@uninus.test',
            'password' => 'Rahasia123!',
        ])->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
        $this->get(route('admin.dashboard'))->assertOk();
    }

    public function test_admin_dapat_membuka_semua_menu_portal_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach ([
            route('admin.dashboard'),
            route('admin.agenda.index'),
            route('admin.agenda.create'),
            route('admin.posts.index', ['type' => 'berita']),
            route('admin.posts.create', ['type' => 'berita']),
            route('admin.posts.index', ['type' => 'pengumuman']),
            route('admin.posts.create', ['type' => 'pengumuman']),
            route('admin.users.index'),
            route('admin.users.create'),
            route('admin.konten-portal'),
            route('admin.prodi-fasilitas'),
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_editor_dapat_mengelola_konten_tapi_mendapat_403_pada_manajemen_pengguna(): void
    {
        $editor = User::factory()->editor()->create();
        $this->actingAs($editor);

        $this->get(route('admin.dashboard'))->assertOk();
        $this->get(route('admin.agenda.index'))->assertOk();
        $this->get(route('admin.agenda.create'))->assertOk();
        $this->get(route('admin.posts.index', ['type' => 'berita']))->assertOk();
        $this->get(route('admin.posts.index', ['type' => 'pengumuman']))->assertOk();

        $this->get(route('admin.users.index'))->assertForbidden();
        $this->get(route('admin.users.create'))->assertForbidden();
        $this->post(route('admin.users.store'), [
            'name' => 'Pengguna Baru',
            'email' => 'baru@uninus.test',
            'role' => 'editor',
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
        ])->assertForbidden();
        $this->get(route('admin.konten-portal'))->assertForbidden();
        $this->get(route('admin.prodi-fasilitas'))->assertForbidden();

        $target = User::factory()->admin()->create();
        $this->get(route('admin.users.edit', $target))->assertForbidden();
        $this->put(route('admin.users.update', $target), [
            'name' => 'Diubah Editor',
            'email' => $target->email,
            'role' => User::ROLE_EDITOR,
        ])->assertForbidden();
        $this->delete(route('admin.users.destroy', $target))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $target->id, 'role' => User::ROLE_ADMIN]);

        $this->assertTrue(Gate::forUser($editor)->allows('access-admin'));
        $this->assertTrue(Gate::forUser($editor)->denies('manage-portal'));
        $this->assertTrue($editor->can('create', Post::class));
        $this->assertTrue($editor->can('create', ReligiousEvent::class));
        $this->assertFalse($editor->can('viewAny', User::class));
    }

    public function test_policy_mencegah_admin_menghapus_akunnya_sendiri(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->delete(route('admin.users.destroy', $admin))->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }
}
