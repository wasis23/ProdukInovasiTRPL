<?php

namespace Tests\Feature;

use App\Models\News;
use Database\Seeders\NewsDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NewsDemoSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_demo_news_seeder_creates_four_published_items_without_duplicates(): void
    {
        Storage::fake('public');

        $this->seed(NewsDemoSeeder::class);
        $this->seed(NewsDemoSeeder::class);

        $this->assertSame(4, News::count());
        $this->assertSame(4, News::published()->count());
        $this->assertNotEmpty(News::first()->cover_image);
        Storage::disk('public')->assertExists(News::first()->cover_image);

        $this->get(route('public.news.index'))
            ->assertOk()
            ->assertSee('[Contoh] Workshop Pengembangan Aplikasi Web Modern')
            ->assertSee('[Contoh] Pameran Proyek Akhir Mahasiswa TRPL');
    }

    public function test_news_detail_displays_seeded_cover_image(): void
    {
        Storage::fake('public');
        $this->seed(NewsDemoSeeder::class);
        $news = News::first();

        $this->get(route('public.news.show', $news->slug))
            ->assertOk()
            ->assertSee('src="' . asset('storage/' . $news->cover_image) . '"', false)
            ->assertSee('alt="' . $news->title . '"', false);
    }
}
