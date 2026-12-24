<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminContentManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dapat_mengelola_berita_pengumuman_dan_pengguna(): void
    {
        $admin = User::factory()->admin()->create();
        $this->actingAs($admin);

        $this->post(route('admin.posts.store', ['type' => 'pengumuman']), [
            'title' => 'Pendaftaran KKN Gelombang III',
            'category' => 'Kemahasiswaan',
            'excerpt' => 'Pendaftaran dibuka melalui SIAKAD.',
            'content' => 'Seluruh mahasiswa semester VI dapat mendaftar.',
            'is_published' => 1,
        ])->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']));

        $pengumuman = Post::ofType(Post::TYPE_PENGUMUMAN)
            ->where('slug', 'pendaftaran-kkn-gelombang-iii')
            ->firstOrFail();

        $this->get(route('pengumuman.show', $pengumuman->slug))
            ->assertOk()
            ->assertSee('Pendaftaran KKN Gelombang III');

        $this->delete(route('admin.posts.destroy', ['type' => 'pengumuman', 'post' => $pengumuman]))
            ->assertRedirect(route('admin.posts.index', ['type' => 'pengumuman']));
        $this->assertDatabaseMissing('posts', ['id' => $pengumuman->id]);

        $this->post(route('admin.users.store'), [
            'name' => 'Editor Baru',
            'email' => 'editor-baru@uninus.test',
            'role' => User::ROLE_EDITOR,
            'password' => 'Rahasia123!',
            'password_confirmation' => 'Rahasia123!',
        ])->assertRedirect(route('admin.users.index'));

        $user = User::where('email', 'editor-baru@uninus.test')->firstOrFail();
        $this->assertTrue($user->isEditor());
        $this->assertTrue(Hash::check('Rahasia123!', $user->password));

        $this->put(route('admin.users.update', $user), [
            'name' => 'Editor Senior',
            'email' => $user->email,
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('admin.users.index'));

        $this->assertTrue($user->fresh()->isAdmin());

        $this->delete(route('admin.users.destroy', $user))
            ->assertRedirect(route('admin.users.index'));
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
