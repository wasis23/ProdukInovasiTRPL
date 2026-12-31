<?php

namespace Tests\Feature;

use App\Models\Partner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AboutProgramTest extends TestCase
{
    use RefreshDatabase;

    public function test_about_page_shows_video_program_direction_and_active_partner_logos(): void
    {
        Partner::create([
            'name' => 'Mitra Aktif',
            'logo_path' => 'partners/mitra-aktif.png',
            'sort_order' => 1,
        ]);
        Partner::create([
            'name' => 'Mitra Nonaktif',
            'logo_path' => 'partners/mitra-nonaktif.png',
            'sort_order' => 2,
            'is_active' => false,
        ]);

        $this->get(route('public.tentang'))
            ->assertOk()
            ->assertSee('https://www.youtube-nocookie.com/embed/JMlWQG_mSu4?autoplay=1&amp;mute=0&amp;loop=1&amp;playlist=JMlWQG_mSu4&amp;playsinline=1&amp;rel=0', false)
            ->assertSee('allow="accelerometer; autoplay;', false)
            ->assertSee('Akreditasi Unggul')
            ->assertSee('Jenjang S1 Terapan')
            ->assertSee('Menjadi pusat pendidikan vokasi unggulan')
            ->assertSee('Misi')
            ->assertSee('Tujuan')
            ->assertSee('Menjalin kerja sama tingkat nasional maupun internasional')
            ->assertSee('Menghasilkan penelitian unggulan')
            ->assertSee('Mitra Aktif')
            ->assertSee('/storage/partners/mitra-aktif.png')
            ->assertDontSee('Mitra Nonaktif')
            ->assertDontSee('Lihat hasil inovasi')
            ->assertDontSee('Produk inovasi')
            ->assertDontSee('Tenaga pendidik')
            ->assertDontSee('Project mahasiswa');
    }

    public function test_about_page_hides_partner_slider_when_no_active_logos_exist(): void
    {
        $this->get(route('public.tentang'))
            ->assertOk()
            ->assertDontSee('Mitra Kami');
    }
}
