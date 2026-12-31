<?php

namespace Tests\Feature;

use App\Models\Dosen;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SyncSintaAuthorsCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_command_is_scheduled_for_the_tenth_at_eight_pm_jakarta_time(): void
    {
        $event = collect(app(Schedule::class)->events())
            ->first(fn ($event): bool => str_contains($event->command ?? '', 'sinta:sync-authors'));

        $this->assertNotNull($event);
        $this->assertSame('0 20 10 * *', $event->expression);
        $this->assertSame('Asia/Jakarta', $event->timezone);
    }

    public function test_command_syncs_academic_outputs_without_replacing_lecturer_name(): void
    {
        config(['services.zapi.key' => 'test-api-key']);

        $dosen = Dosen::create([
            'name' => 'Dr. Nama Lokal, M.Kom.',
            'sinta_id' => '6969506',
            'publications' => [['title' => 'Publikasi Lama']],
        ]);

        Http::fake(function (Request $request) {
            parse_str((string) parse_url($request->url(), PHP_URL_QUERY), $query);

            $data = match ($query['view'] ?? '') {
                'scopus' => [
                    'name' => 'Nama Baru, M.Kom.',
                    'metrics' => [
                        'sintaScoreOverall' => 321,
                        'indexes' => [
                            'googleScholar' => ['hIndex' => 7],
                            'scopus' => ['hIndex' => 3],
                        ],
                    ],
                    'items' => [[
                        'title' => 'Artikel Baru',
                        'year' => 2026,
                        'publicationName' => 'Jurnal Baru',
                        'url' => 'https://journal.example.test/article',
                    ]],
                ],
                'books' => [
                    'items' => [[
                        'title' => 'Buku Baru',
                        'year' => 2025,
                        'publisher' => 'Penerbit Baru',
                    ]],
                ],
                'iprs' => [
                    'items' => [[
                        'title' => 'HKI Baru',
                        'year' => 2025,
                        'issuer' => 'Kementerian Hukum',
                    ]],
                ],
                'researches' => [
                    'items' => [[
                        'title' => 'Hibah Baru',
                        'year' => 2026,
                        'scheme' => 'Penelitian Kompetitif Nasional',
                        'leader' => 'Dr. Nama Lokal',
                        'fundAmount' => 50000000,
                    ]],
                ],
                default => ['items' => []],
            };

            return Http::response([
                'project' => 'research:sinta',
                'data' => $data,
            ]);
        });

        $this->artisan('sinta:sync-authors')
            ->expectsOutputToContain('Sinkronisasi selesai: 1 berhasil, 0 gagal.')
            ->assertExitCode(0);

        $dosen->refresh();

        $this->assertSame('Dr. Nama Lokal, M.Kom.', $dosen->name);
        $this->assertSame(321, $dosen->sinta_score);
        $this->assertSame(7, $dosen->google_scholar_h_index);
        $this->assertSame(3, $dosen->scopus_h_index);
        $this->assertSame('Artikel Baru', $dosen->publications[0]['title']);
        $this->assertSame('Buku Baru', $dosen->books[0]['title']);
        $this->assertSame('HKI Baru', $dosen->intellectual_properties[0]['title']);
        $this->assertSame('Hibah Baru', $dosen->grants[0]['title']);
        $this->assertSame('50000000', $dosen->grants[0]['fund']);
        Http::assertSentCount(6);
    }

    public function test_command_returns_failure_and_logs_an_api_error(): void
    {
        config(['services.zapi.key' => 'test-api-key']);

        Dosen::create([
            'name' => 'Dosen API Error',
            'sinta_id' => '6969506',
        ]);

        Http::fake([
            '*view=scopus*' => Http::response([], 429),
        ]);

        $this->artisan('sinta:sync-authors')
            ->expectsOutputToContain('Batas penggunaan ZAPI tercapai')
            ->expectsOutputToContain('Sinkronisasi selesai: 0 berhasil, 1 gagal.')
            ->assertExitCode(1);
    }

}
