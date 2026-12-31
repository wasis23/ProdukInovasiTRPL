<?php

namespace Tests\Unit;

use App\Services\SintaApiException;
use App\Services\SintaApiService;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SintaApiServiceTest extends TestCase
{
    public function test_fetch_author_merges_scopus_garuda_and_google_scholar_publications(): void
    {
        config(['services.zapi.key' => 'test-api-key']);

        Http::fake([
            '*view=scopus*' => Http::response([
                'project' => 'research:sinta',
                'data' => [
                    'authorId' => '6969506',
                    'name' => 'Dosen Contoh, M.Kom.',
                    'subjects' => [
                        'Information Systems',
                        ['name' => 'Human-Computer Interaction'],
                        'information systems',
                    ],
                    'metrics' => [
                        'sintaScoreOverall' => 544,
                        'indexes' => [
                            'googleScholar' => ['hIndex' => 12],
                            'scopus' => ['hIndex' => 4],
                        ],
                    ],
                    'items' => [
                        [
                            'title' => 'Artikel Contoh',
                            'year' => 2024,
                            'publicationName' => 'Jurnal Contoh',
                            'publicationUrl' => 'https://journal.example.test/artikel',
                            'doi' => '10.1000/example',
                        ],
                    ],
                ],
            ]),
            '*view=garuda*' => Http::response([
                'project' => 'research:sinta',
                'data' => [
                    'items' => [
                        [
                            'title' => 'Artikel Contoh',
                            'year' => 2024,
                            'publicationName' => 'Jurnal Contoh',
                            'doi' => 'https://doi.org/10.1000/example',
                        ],
                        [
                            'title' => 'Artikel Garuda',
                            'year' => 2022,
                            'publicationName' => 'Jurnal Garuda',
                            'url' => 'https://garuda.kemdikbud.go.id/article/123',
                        ],
                    ],
                ],
            ]),
            '*view=googleScholar*' => Http::response([
                'project' => 'research:sinta',
                'data' => [
                    'items' => [
                        [
                            'title' => 'Artikel Contoh',
                            'year' => 2024,
                            'publicationName' => 'Jurnal Contoh',
                            'doi' => '10.1000/example',
                        ],
                        [
                            'title' => 'Artikel Scholar',
                            'year' => 2023,
                            'publicationName' => 'Jurnal Scholar',
                            'url' => 'https://scholar.google.com/scholar?q=artikel',
                        ],
                        ['title' => 'Artikel tanpa tahun'],
                    ],
                ],
            ]),
            '*view=iprs*' => Http::response([
                'project' => 'research:sinta',
                'data' => [
                    'items' => [[
                        'title' => 'Aplikasi Pembelajaran Digital',
                        'year' => 2025,
                        'issuer' => 'Kementerian Hukum',
                        'url' => 'https://hki.example.test/record/1',
                    ]],
                ],
            ]),
            '*view=books*' => Http::response([
                'project' => 'research:sinta',
                'data' => [
                    'items' => [[
                        'title' => 'Rekayasa Perangkat Lunak Modern',
                        'year' => 2024,
                        'publisher' => 'Penerbit Kampus',
                        'url' => 'https://books.example.test/rekayasa',
                    ]],
                ],
            ]),
            '*view=researches*' => Http::response([
                'project' => 'research:sinta',
                'data' => [
                    'items' => [[
                        'title' => 'Hibah Deteksi Dini',
                        'year' => 2026,
                        'scheme' => 'Penelitian Kompetitif Nasional ( PFR )',
                        'leader' => 'Dosen Contoh',
                        'fundAmount' => 112210000,
                    ]],
                ],
            ]),
        ]);

        $profile = app(SintaApiService::class)->fetchAuthor('6969506');

        $this->assertSame('Dosen Contoh, M.Kom.', $profile['name']);
        $this->assertSame(['Information Systems', 'Human-Computer Interaction'], $profile['keahlian']);
        $this->assertSame(544, $profile['sinta_score']);
        $this->assertSame(12, $profile['google_scholar_h_index']);
        $this->assertSame(4, $profile['scopus_h_index']);
        $this->assertSame([
            [
                'title' => 'Artikel Contoh',
                'year' => '2024',
                'journal' => 'Jurnal Contoh',
                'source' => 'Scopus, Garuda, Google Scholar',
                'url' => 'https://journal.example.test/artikel',
            ],
            [
                'title' => 'Artikel Garuda',
                'year' => '2022',
                'journal' => 'Jurnal Garuda',
                'source' => 'Garuda',
                'url' => 'https://garuda.kemdikbud.go.id/article/123',
            ],
            [
                'title' => 'Artikel Scholar',
                'year' => '2023',
                'journal' => 'Jurnal Scholar',
                'source' => 'Google Scholar',
                'url' => 'https://scholar.google.com/scholar?q=artikel',
            ],
            [
                'title' => 'Artikel tanpa tahun',
                'year' => '',
                'journal' => 'Tidak dicantumkan',
                'source' => 'Google Scholar',
                'url' => 'https://scholar.google.com/scholar?q=Artikel%20tanpa%20tahun',
            ],
        ], $profile['publications']);

        $this->assertSame([[
            'title' => 'Rekayasa Perangkat Lunak Modern',
            'year' => '2024',
            'publisher' => 'Penerbit Kampus',
            'source' => 'SINTA',
            'url' => 'https://books.example.test/rekayasa',
        ]], $profile['books']);
        $this->assertSame([[
            'title' => 'Aplikasi Pembelajaran Digital',
            'date' => '2025',
            'issuer' => 'Kementerian Hukum',
            'url' => 'https://hki.example.test/record/1',
        ]], $profile['intellectual_properties']);
        $this->assertSame([[
            'title' => 'Hibah Deteksi Dini',
            'year' => '2026',
            'scheme' => 'Penelitian Kompetitif Nasional ( PFR )',
            'leader' => 'Dosen Contoh',
            'fund' => '112210000',
        ]], $profile['grants']);
        $this->assertSame(6, $profile['request_count']);

        foreach (['scopus', 'garuda', 'googleScholar', 'iprs', 'books', 'researches'] as $view) {
            Http::assertSent(fn (Request $request): bool => $request->hasHeader('x-api-key', 'test-api-key')
                && str_contains($request->url(), 'view='.$view)
            );
        }
    }

    public function test_fetch_author_collects_additional_pages_until_the_source_is_exhausted(): void
    {
        config(['services.zapi.key' => 'test-api-key']);

        $firstPage = [];

        for ($index = 1; $index <= 10; $index++) {
            $firstPage[] = [
                'title' => "Artikel Scopus {$index}",
                'year' => 2024,
                'publicationName' => 'Jurnal Contoh',
            ];
        }

        Http::fake(function (Request $request) use ($firstPage) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);
            $view = $query['view'] ?? '';
            $page = (int) ($query['page'] ?? 1);

            $items = match ([$view, $page]) {
                ['scopus', 1] => $firstPage,
                ['scopus', 2] => [[
                    'title' => 'Artikel Scopus 11',
                    'year' => 2024,
                    'publicationName' => 'Jurnal Contoh',
                ]],
                default => [],
            };

            return Http::response([
                'project' => 'research:sinta',
                'data' => ['items' => $items],
            ]);
        });

        $profile = app(SintaApiService::class)->fetchAuthor('6969506');

        $this->assertCount(11, $profile['publications']);
        $this->assertSame(7, $profile['request_count']);
        $this->assertFalse($profile['pagination_limited']);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'view=scopus')
            && str_contains($request->url(), 'page=2')
        );
    }

    public function test_fetch_author_reports_missing_api_key(): void
    {
        config(['services.zapi.key' => null]);

        $this->expectException(SintaApiException::class);
        $this->expectExceptionMessage('ZAPI_API_KEY');

        app(SintaApiService::class)->fetchAuthor('6969506');
    }

    public function test_fetch_author_surfaces_api_access_and_quota_errors(): void
    {
        config(['services.zapi.key' => 'test-api-key']);
        Http::fake([
            '*view=scopus*' => Http::response([], 429),
        ]);

        $this->expectException(SintaApiException::class);
        $this->expectExceptionMessage('kuota');

        app(SintaApiService::class)->fetchAuthor('6969506');
    }

    public function test_fetch_expertise_returns_unique_subjects(): void
    {
        config(['services.zapi.key' => 'test-api-key']);

        Http::fake([
            '*view=scopus*' => Http::response([
                'project' => 'research:sinta',
                'data' => [
                    'profile' => [
                        'expertise' => 'Artificial Intelligence, Machine Learning; artificial intelligence',
                    ],
                ],
            ]),
        ]);

        $subjects = app(SintaApiService::class)->fetchExpertise('6969506');

        $this->assertSame(['Artificial Intelligence', 'Machine Learning'], $subjects);
        Http::assertSentCount(1);
    }
}
