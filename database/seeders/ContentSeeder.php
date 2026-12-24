<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\ReligiousEvent;
use App\Models\User;
use Database\Seeders\Data\SampleContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $authorId = User::where('role', User::ROLE_ADMIN)->value('id');

        foreach (SampleContent::berita() as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'type' => Post::TYPE_BERITA,
                    'user_id' => $authorId,
                    'is_published' => true,
                ])
            );
        }

        foreach (SampleContent::pengumuman() as $item) {
            Post::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'type' => Post::TYPE_PENGUMUMAN,
                    'user_id' => $authorId,
                    'is_published' => true,
                ])
            );
        }

        foreach (SampleContent::religiousEvents() as $item) {
            ReligiousEvent::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['user_id' => $authorId])
            );
        }
    }
}
