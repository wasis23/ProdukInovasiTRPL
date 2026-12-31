<?php

namespace Tests\Feature;

use App\Models\News;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NewsPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_news_is_shown_on_home_and_public_pages(): void
    {
        $publishedNews = $this->createNews([
            'title' => 'Kegiatan Workshop IoT',
            'slug' => 'kegiatan-workshop-iot',
            'content' => '<p>Isi <strong>berita terbaru</strong></p>',
            'is_published' => true,
        ]);
        $draftNews = $this->createNews([
            'title' => 'Berita Draft',
            'slug' => 'berita-draft',
            'is_published' => false,
        ]);
        $scheduledNews = $this->createNews([
            'title' => 'Berita Terjadwal',
            'slug' => 'berita-terjadwal',
            'is_published' => true,
            'published_at' => now()->addDay(),
        ]);

        $this->get(route('public.home'))
            ->assertOk()
            ->assertSee($publishedNews->title)
            ->assertDontSee($draftNews->title)
            ->assertDontSee($scheduledNews->title);

        $this->get(route('public.news.index'))
            ->assertOk()
            ->assertSee($publishedNews->title)
            ->assertDontSee($draftNews->title)
            ->assertDontSee($scheduledNews->title);

        $this->get(route('public.news.show', $publishedNews->slug))
            ->assertOk()
            ->assertSee($publishedNews->title)
            ->assertSee('berita terbaru');

        $this->get(route('public.news.show', $draftNews->slug))
            ->assertNotFound();
    }

    public function test_english_news_content_is_used_when_available(): void
    {
        $news = $this->createNews([
            'title' => 'Judul Bahasa Indonesia',
            'title_en' => 'English Title',
            'slug' => 'english-news',
            'category' => 'Informasi',
            'category_en' => 'Information',
            'excerpt' => 'Ringkasan Indonesia.',
            'excerpt_en' => 'English summary.',
            'content' => '<p>Isi Indonesia.</p>',
            'content_en' => '<p>English content.</p>',
        ]);

        $this->withSession(['locale' => 'en'])
            ->get(route('public.news.show', $news->slug))
            ->assertOk()
            ->assertSee('English Title')
            ->assertSee('Information')
            ->assertSee('English summary.')
            ->assertSee('English content.');

        $this->withSession(['locale' => 'id'])
            ->get(route('public.news.show', $news->slug))
            ->assertOk()
            ->assertSee('Judul Bahasa Indonesia')
            ->assertSee('Isi Indonesia.');
    }


    private function createNews(array $attributes = []): News
    {
        return News::create(array_merge([
            'title' => 'Berita Contoh',
            'slug' => 'berita-contoh',
            'category' => 'Informasi',
            'excerpt' => 'Ringkasan berita contoh.',
            'content' => '<p>Isi berita contoh.</p>',
            'is_published' => true,
            'published_at' => now(),
        ], $attributes));
    }
}
