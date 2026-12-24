<?php

namespace Tests\Feature;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\Post;
use App\Models\ReligiousEvent;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Stage1DataTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_mengambil_akun_admin_dari_env_dan_idempoten(): void
    {
        $envKeys = ['ADMIN_EMAIL', 'ADMIN_PASSWORD', 'EDITOR_EMAIL', 'EDITOR_PASSWORD'];
        $original = [];
        foreach ($envKeys as $key) {
            $original[$key] = [$_ENV[$key] ?? null, $_SERVER[$key] ?? null, getenv($key)];
        }

        $_ENV['ADMIN_EMAIL'] = $_SERVER['ADMIN_EMAIL'] = 'admin-staging@uninus.test';
        $_ENV['ADMIN_PASSWORD'] = $_SERVER['ADMIN_PASSWORD'] = 'RahasiaAdmin123!';
        $_ENV['EDITOR_EMAIL'] = $_SERVER['EDITOR_EMAIL'] = 'editor-staging@uninus.test';
        $_ENV['EDITOR_PASSWORD'] = $_SERVER['EDITOR_PASSWORD'] = 'RahasiaEditor123!';

        try {
            $this->seed();

            $admin = User::where('email', 'admin-staging@uninus.test')->firstOrFail();
            $this->assertTrue($admin->isAdmin());
            $this->assertTrue(Hash::check('RahasiaAdmin123!', $admin->password));

            $editor = User::where('email', 'editor-staging@uninus.test')->firstOrFail();
            $this->assertTrue($editor->isEditor());

            $this->assertDatabaseCount('pages', 6);
            $this->assertDatabaseCount('study_programs', 6);
            $this->assertDatabaseCount('facilities', 4);
            $this->assertDatabaseCount('hero_slides', 3);
            $this->assertDatabaseCount('site_links', 10);
            $this->assertDatabaseCount('posts', 12);
            $this->assertDatabaseCount('religious_events', 10);

            $this->seed();
            $this->assertDatabaseCount('users', 2);
            $this->assertDatabaseCount('posts', 12);
            $this->assertDatabaseCount('religious_events', 10);
            $this->assertDatabaseCount('pages', 6);
        } finally {
            foreach ($original as $key => [$env, $server, $getenv]) {
                if ($env === null) {
                    unset($_ENV[$key]);
                } else {
                    $_ENV[$key] = $env;
                }
                if ($server === null) {
                    unset($_SERVER[$key]);
                } else {
                    $_SERVER[$key] = $server;
                }
                if ($getenv === false) {
                    putenv($key);
                } else {
                    putenv($key.'='.$getenv);
                }
            }
        }
    }

    public function test_factory_dan_relasi_seluruh_model_berfungsi(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->for($admin, 'author')->pengumuman()->create();
        $event = ReligiousEvent::factory()->for($admin, 'author')->past()->create();
        $page = Page::factory()->visi()->create();
        $program = StudyProgram::factory()->create();
        $facility = Facility::factory()->create();
        $slide = HeroSlide::factory()->create();
        $link = SiteLink::factory()->create();

        $this->assertTrue($post->author->is($admin));
        $this->assertTrue($event->author->is($admin));
        $this->assertTrue($event->is_past);
        $this->assertSame(Post::TYPE_PENGUMUMAN, $post->type);
        $this->assertSame(Page::TYPE_VISI, $page->type);
        $this->assertSame(1, $admin->posts()->count());
        $this->assertSame(1, $admin->religiousEvents()->count());
        $this->assertTrue($program->is_published);
        $this->assertTrue($facility->is_published);
        $this->assertTrue($slide->is_published);
        $this->assertSame('sistem-informasi', $link->group_name);

        $this->assertSame(0, ReligiousEvent::published()->upcoming()->count());
        $this->assertSame(1, ReligiousEvent::published()->past()->count());
        $this->assertSame(1, Page::published()->ofType(Page::TYPE_VISI)->count());
        $this->assertSame(1, SiteLink::published()->ofGroup('sistem-informasi')->count());
    }
}
