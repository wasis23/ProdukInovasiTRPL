<?php

namespace App\Console\Commands;

use App\Models\Dosen;
use App\Services\SintaApiException;
use App\Services\SintaApiService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SyncSintaAuthors extends Command
{
    protected $signature = 'sinta:sync-authors';

    protected $description = 'Synchronize lecturer metrics and academic outputs from SINTA';

    public function handle(SintaApiService $sintaApi): int
    {
        $dosens = Dosen::query()
            ->whereNotNull('sinta_id')
            ->where('sinta_id', '!=', '')
            ->orderBy('id')
            ->get();

        if ($dosens->isEmpty()) {
            $this->info('Tidak ada dosen dengan SINTA ID untuk disinkronkan.');

            return self::SUCCESS;
        }

        $failed = 0;

        foreach ($dosens as $dosen) {
            try {
                $profile = $sintaApi->fetchAuthor($dosen->sinta_id);
            } catch (SintaApiException $exception) {
                $failed++;
                $this->error("Gagal menyinkronkan {$dosen->name} (SINTA {$dosen->sinta_id}): {$exception->getMessage()}");

                Log::error('Scheduled SINTA author sync failed.', [
                    'dosen_id' => $dosen->id,
                    'sinta_id' => $dosen->sinta_id,
                    'error' => $exception->getMessage(),
                ]);

                continue;
            }

            $attributes = [];

            foreach (['sinta_score', 'google_scholar_h_index', 'scopus_h_index'] as $field) {
                if ($profile[$field] !== null) {
                    $attributes[$field] = $profile[$field];
                }
            }

            if ($profile['keahlian'] !== []) {
                $attributes['keahlian'] = implode("\n", $profile['keahlian']);
            }

            foreach (['publications', 'books', 'intellectual_properties', 'grants'] as $field) {
                if ($profile[$field] !== []) {
                    $attributes[$field] = $profile[$field];
                }
            }

            if ($attributes !== []) {
                $dosen->update($attributes);
            }

            $this->line(sprintf(
                '%s: %d jurnal, %d buku, %d HKI, %d hibah (%d permintaan ZAPI).',
                $dosen->name,
                count($profile['publications']),
                count($profile['books']),
                count($profile['intellectual_properties']),
                count($profile['grants']),
                $profile['request_count'],
            ));

            if ($profile['pagination_limited']) {
                $this->warn("Batas 10 halaman per sumber tercapai untuk {$dosen->name}; mungkin masih ada data lanjutan.");
            }
        }

        $synced = $dosens->count() - $failed;
        $this->info("Sinkronisasi selesai: {$synced} berhasil, {$failed} gagal.");

        return $failed === 0 ? self::SUCCESS : self::FAILURE;
    }
}
