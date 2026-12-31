<?php

namespace Tests\Feature;

use App\Models\Dosen;
use Database\Seeders\DosenSintaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DosenPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_dosen_list_shows_profile_summary_and_links_to_detail_page(): void
    {
        $dosen = $this->createDosenWithAcademicActivities();

        $this->get(route('public.dosen'))
            ->assertOk()
            ->assertSee('Dr. Budi Santoso, M.Kom.')
            ->assertSee('Jabatan Fungsional')
            ->assertSee('Lektor')
            ->assertSee('Lihat detail dosen')
            ->assertSee('href="https://sinta.kemdiktisaintek.go.id/authors/profile/6022806"', false)
            ->assertSee(route('public.dosen.show', ['slug' => $dosen->slug]), false)
            ->assertSee('id="dosen-search"', false)
            ->assertSee('data-dosen-card', false)
            ->assertSee('dosen-search-empty', false)
            ->assertSee('Cari dosen...')
            ->assertDontSee('0012345678')
            ->assertDontSee('mailto:budi@example.test')
            ->assertDontSee('Bidang Keahlian')
            ->assertDontSee('Indeks Publikasi')
            ->assertDontSee('Explainable Diabetes Prediction')
            ->assertDontSee('Metode Diagnostik Digital');
    }

    public function test_dosen_detail_page_shows_publication_metrics_and_academic_activities(): void
    {
        $dosen = $this->createDosenWithAcademicActivities();

        $this->assertSame(
            '/dosen/dr-budi-santoso-mkom',
            route('public.dosen.show', ['slug' => $dosen->slug], false),
        );

        $this->get(route('public.dosen.show', ['slug' => $dosen->slug]))
            ->assertOk()
            ->assertSee('Indeks Publikasi')
            ->assertSee('6022806')
            ->assertSee('href="https://sinta.kemdiktisaintek.go.id/authors/profile/6022806"', false)
            ->assertSee('893')
            ->assertSee('H-Index Google')
            ->assertSee('H-Index Scopus')
            ->assertSee('Explainable Diabetes Prediction')
            ->assertSee('International Journal of Intelligent Engineering and Systems')
            ->assertSee('href="https://example.test/publication"', false)
            ->assertSeeInOrder(['Profile', 'Mata Kuliah', 'Hibah', 'Publikasi', 'Buku', 'Kekayaan Intelektual', 'Penelitian', 'Pengabdian'])
            ->assertSee('Bidang Keahlian')
            ->assertSee('Latar Belakang Pendidikan')
            ->assertSee('Kompetensi / Sertifikasi')
            ->assertSee('Minat Penelitian')
            ->assertSee('Doctor, Teknik Elektro, Universitas Gadjah Mada')
            ->assertSee('Sertifikat Pendidik')
            ->assertSee('Machine Learning untuk kesehatan')
            ->assertSee('Rekayasa Perangkat Lunak')
            ->assertSee('Hibah Riset Kompetitif')
            ->assertSee('Rp150.000.000')
            ->assertSee('Buku Pengembangan Aplikasi')
            ->assertSee('Penerbit Contoh')
            ->assertDontSee('href="https://example.test/book"', false)
            ->assertDontSee('href="https://example.test/ip"', false)
            ->assertDontSee('Penerbit / Pemberi Paten')
            ->assertSee('Metode Diagnostik Digital')
            ->assertSee('2025-07-14')
            ->assertSee('Penelitian')
            ->assertSee('Pengembangan Model Perangkat Lunak')
            ->assertSee('Pengabdian')
            ->assertSee('Pelatihan Literasi Digital')
            ->assertSee('Semarang')
            ->assertDontSee('Belum ada data publikasi.');
    }

    public function test_dosen_profile_displays_saved_social_media_links_with_icons(): void
    {
        $dosen = Dosen::create([
            'name' => 'Dosen Media Sosial',
            'jabatan' => 'Lektor',
            'social_media' => [
                ['platform' => 'instagram', 'url' => 'https://instagram.com/dosen'],
                ['platform' => 'linkedin', 'url' => 'https://linkedin.com/in/dosen'],
            ],
        ]);

        $this->get(route('public.dosen.show', ['slug' => $dosen->slug]))
            ->assertOk()
            ->assertSee('Ikuti Media Sosial')
            ->assertSee('aria-label="Instagram"', false)
            ->assertSee('<svg class="h-5 w-5"', false)
            ->assertSee('href="https://instagram.com/dosen"', false)
            ->assertSee('aria-label="LinkedIn"', false)
            ->assertSee('href="https://linkedin.com/in/dosen"', false);
    }

    public function test_numeric_dosen_url_redirects_to_the_name_slug(): void
    {
        $dosen = $this->createDosenWithAcademicActivities();

        $this->get('/dosen/'.$dosen->id)
            ->assertStatus(301)
            ->assertRedirect(route('public.dosen.show', ['slug' => $dosen->slug]));
    }

    public function test_unknown_dosen_slug_returns_not_found(): void
    {
        $this->get('/dosen/dosen-yang-tidak-ada')
            ->assertNotFound();
    }

    public function test_detail_page_shows_five_newest_publications_and_a_show_all_control(): void
    {
        $dosen = $this->createDosenWithAcademicActivities();
        $publications = [];

        foreach ([2020, 2025, 2022, 2024, 2021, 2023] as $year) {
            $publications[] = [
                'title' => "Artikel {$year}",
                'year' => (string) $year,
                'journal' => 'Jurnal Contoh',
                'source' => 'SINTA',
            ];
        }

        $dosen->update(['publications' => $publications]);

        $this->get(route('public.dosen.show', ['slug' => $dosen->slug]))
            ->assertOk()
            ->assertSee('<table', false)
            ->assertSeeInOrder([
                'Artikel 2025',
                'Artikel 2024',
                'Artikel 2023',
                'Artikel 2022',
                'Artikel 2021',
            ])
            ->assertSee('Artikel 2020')
            ->assertSee('Lihat semua (6)')
            ->assertSee('width: 42%', false)
            ->assertSee('width: 9%', false)
            ->assertSee('x-cloak x-show="expanded.publications"', false);
    }

    public function test_missing_profile_and_metric_values_are_shown_as_unavailable(): void
    {
        $dosen = Dosen::create(['name' => 'Dosen Tanpa Data Lengkap']);

        $this->get(route('public.dosen.show', ['slug' => $dosen->slug]))
            ->assertOk()
            ->assertSee('Belum tersedia')
            ->assertSee('—');
    }

    public function test_sinta_seeder_adds_the_provided_lecturer_profiles_and_links(): void
    {
        $this->seed(DosenSintaSeeder::class);

        $profiles = [
            'MUHAMMAD NURFAUZI SAHONO, M.Kom' => '6969506',
            'DWI ISKANDAR, M.Kom' => '6130532',
            'BASKORO ADI WICAKSONO, ST,M.Eng' => '7019904',
            'NORMA PUSPITASARI M.Kom' => '6047987',
            'EDY SUSENA, M.Kom' => '6044004',
            'EDY SUSANTO, M.Kom' => '6091778',
            'CANGGIH AJIKA PAMUNGKAS, M.Kom' => '6045732',
        ];

        $response = $this->get(route('public.dosen'))->assertOk();

        foreach ($profiles as $name => $sintaId) {
            $response
                ->assertSee($name)
                ->assertSee('href="https://sinta.kemdiktisaintek.go.id/authors/profile/'.$sintaId.'"', false);
        }

        $this->assertSame(7, Dosen::count());
    }

    private function createDosenWithAcademicActivities(): Dosen
    {
        return Dosen::create([
            'name' => 'Dr. Budi Santoso, M.Kom.',
            'nidn' => '0012345678',
            'jabatan' => 'Lektor',
            'keahlian' => "Software Engineering\nInformation Systems",
            'education_background' => [[
                'text' => 'Doctor, Teknik Elektro, Universitas Gadjah Mada, Indonesia, 08/2015 - 12/2020',
            ]],
            'certifications' => [[
                'text' => 'Sertifikat Pendidik, 2021',
            ]],
            'research_interests' => [[
                'text' => 'Machine Learning untuk kesehatan',
            ]],
            'courses' => [[
                'name' => 'Rekayasa Perangkat Lunak',
                'code' => 'RPL301',
                'credits' => '3',
            ]],
            'grants' => [[
                'title' => 'Hibah Riset Kompetitif',
                'year' => '2025',
                'scheme' => 'Penelitian Kompetitif Nasional',
                'leader' => 'Dr. Budi Santoso',
                'fund' => '150000000',
            ]],
            'email' => 'budi@example.test',
            'sinta_id' => '6022806',
            'sinta_score' => 893,
            'google_scholar_h_index' => 8,
            'scopus_h_index' => 6,
            'publications' => [[
                'title' => 'Explainable Diabetes Prediction',
                'year' => '2026',
                'journal' => 'International Journal of Intelligent Engineering and Systems',
                'source' => 'SINTA',
                'url' => 'https://example.test/publication',
            ]],
            'books' => [[
                'title' => 'Buku Pengembangan Aplikasi',
                'year' => '2024',
                'publisher' => 'Penerbit Contoh',
                'source' => 'SINTA',
                'url' => 'https://example.test/book',
            ]],
            'intellectual_properties' => [[
                'title' => 'Metode Diagnostik Digital',
                'date' => '2025-07-14',
                'issuer' => 'Universitas Contoh',
                'url' => 'https://example.test/ip',
            ]],
            'researches' => [[
                'title' => 'Pengembangan Model Perangkat Lunak',
                'year' => '2025',
                'institution' => 'Universitas Contoh',
                'role' => 'Anggota',
            ]],
            'community_services' => [[
                'title' => 'Pelatihan Literasi Digital',
                'year' => '2024',
                'location' => 'Semarang',
                'role' => 'Ketua',
            ]],
        ]);
    }
}
