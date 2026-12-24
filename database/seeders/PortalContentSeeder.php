<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Page;
use App\Models\SiteLink;
use App\Models\StudyProgram;
use Database\Seeders\Data\SampleContent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PortalContentSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        foreach (SampleContent::heroSlides() as $item) {
            HeroSlide::updateOrCreate(
                ['title' => $item['title']],
                array_merge($item, ['is_published' => true])
            );
        }

        foreach (SampleContent::pages() as $item) {
            Page::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_published' => true])
            );
        }

        foreach (SampleContent::studyPrograms() as $item) {
            StudyProgram::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_published' => true])
            );
        }

        foreach (SampleContent::facilities() as $item) {
            Facility::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, ['is_published' => true])
            );
        }

        foreach (SampleContent::siteLinks() as $item) {
            SiteLink::updateOrCreate(
                ['group_name' => $item['group_name'], 'label' => $item['label']],
                array_merge($item, ['is_published' => true])
            );
        }
    }
}
