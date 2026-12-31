<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;

class SintaApiService
{
    private const VIEWS = [
        'scopus' => 'Scopus',
        'garuda' => 'Garuda',
        'googleScholar' => 'Google Scholar',
        'iprs' => 'HKI',
        'books' => 'Buku',
        'researches' => 'Hibah',
    ];

    // The author endpoint does not document pagination, so page traversal is best-effort and bounded.
    private const MAX_PAGES_PER_VIEW = 10;

    /**
     * @return array{
     *     name: ?string,
     *     keahlian: array<int, string>,
     *     sinta_score: ?int,
     *     google_scholar_h_index: ?int,
     *     scopus_h_index: ?int,
     *     publications: array<int, array{title: string, year: string, journal: string, source: string, url: ?string}>,
     *     books: array<int, array{title: string, year: string, publisher: string, source: string, url: ?string}>,
     *     intellectual_properties: array<int, array{title: string, date: string, issuer: string, url: ?string}>,
     *     grants: array<int, array{title: string, year: string, scheme: string, leader: string, fund: string}>,
     *     pagination_limited: bool,
     *     request_count: int
     * }
     */
    public function fetchAuthor(string $authorId): array
    {
        if (! ctype_digit($authorId)) {
            throw new SintaApiException('SINTA ID harus berupa angka.');
        }

        $apiKey = config('services.zapi.key');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new SintaApiException('API key belum diatur. Tambahkan ZAPI_API_KEY ke file .env.');
        }

        $apiKey = trim($apiKey);
        $views = [];

        foreach (self::VIEWS as $view => $source) {
            $views[$view] = $this->fetchView($authorId, $view, $source, $apiKey);
        }

        $name = null;
        $keahlian = [];
        $metrics = [];
        $publications = [];
        $publicationSources = [];
        $publicationIndexes = [];
        $paginationLimited = false;
        $requestCount = 0;

        foreach ($views as $view => $data) {
            $paginationLimited = $paginationLimited || ($data['_pagination_limited'] ?? false);
            $requestCount += $data['_pages_fetched'] ?? 0;

            if ($name === null && is_string($data['name'] ?? null) && trim($data['name']) !== '') {
                $name = trim($data['name']);
            }

            if ($keahlian === []) {
                $keahlian = $this->extractExpertise($data);
            }

            if ($metrics === [] && is_array($data['metrics'] ?? null)) {
                $metrics = $data['metrics'];
            }

            if (! in_array($view, ['scopus', 'garuda', 'googleScholar'], true)) {
                continue;
            }

            $this->mergePublications(
                $publications,
                $publicationSources,
                $publicationIndexes,
                $data['items'] ?? [],
                self::VIEWS[$view],
            );
        }

        foreach ($publications as $index => &$publication) {
            $publication['source'] = implode(', ', $publicationSources[$index]);

            if ($publication['url'] === null) {
                $publication['url'] = $this->googleScholarSearchUrl($publication['title']);
            }
        }
        unset($publication);

        $indexes = is_array($metrics['indexes'] ?? null) ? $metrics['indexes'] : [];
        $googleScholar = is_array($indexes['googleScholar'] ?? null) ? $indexes['googleScholar'] : [];
        $scopus = is_array($indexes['scopus'] ?? null) ? $indexes['scopus'] : [];

        return [
            'name' => $name,
            'keahlian' => $keahlian,
            'sinta_score' => $this->integerMetric($metrics['sintaScoreOverall'] ?? null),
            'google_scholar_h_index' => $this->integerMetric($googleScholar['hIndex'] ?? null),
            'scopus_h_index' => $this->integerMetric($scopus['hIndex'] ?? null),
            'publications' => $publications,
            'books' => $this->mapBooks($views['books']['items'] ?? []),
            'intellectual_properties' => $this->mapIntellectualProperties($views['iprs']['items'] ?? []),
            'grants' => $this->mapGrants($views['researches']['items'] ?? []),
            'pagination_limited' => $paginationLimited,
            'request_count' => $requestCount,
        ];
    }

    /**
     * @param  array<int, array{title: string, year: string, journal: string, source: string, url: ?string}>  $publications
     * @param  array<int, array<int, string>>  $publicationSources
     * @param  array<string, int>  $publicationIndexes
     */
    private function mergePublications(
        array &$publications,
        array &$publicationSources,
        array &$publicationIndexes,
        mixed $items,
        string $source,
    ): void {
        if (! is_array($items)) {
            return;
        }

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $publication = $this->mapPublication($item, $source);

            if ($publication === null) {
                continue;
            }

            $identity = $this->publicationIdentity(
                $item['doi'] ?? null,
                $publication['title'],
                $publication['year'],
            );

            if (! array_key_exists($identity, $publicationIndexes)) {
                $publicationIndexes[$identity] = count($publications);
                $publicationSources[] = [$source];
                $publications[] = $publication;

                continue;
            }

            $index = $publicationIndexes[$identity];

            if (! in_array($source, $publicationSources[$index], true)) {
                $publicationSources[$index][] = $source;
            }

            if ($publications[$index]['url'] === null && $publication['url'] !== null) {
                $publications[$index]['url'] = $publication['url'];
            }

            if ($publications[$index]['journal'] === 'Tidak dicantumkan' && $publication['journal'] !== 'Tidak dicantumkan') {
                $publications[$index]['journal'] = $publication['journal'];
            }
        }
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{title: string, year: string, journal: string, source: string, url: ?string}|null
     */
    private function mapPublication(array $item, string $source): ?array
    {
        $title = $item['title'] ?? null;

        if (! is_string($title) || trim($title) === '') {
            return null;
        }

        $journal = $item['publicationName'] ?? $item['journalName'] ?? $item['journal'] ?? null;

        return [
            'title' => trim($title),
            'year' => $this->yearString($item['year'] ?? $item['publicationYear'] ?? null),
            'journal' => is_string($journal) && trim($journal) !== '' ? trim($journal) : 'Tidak dicantumkan',
            'source' => $source,
            'url' => $this->publicationUrl($item),
        ];
    }

    /**
     * @return array<int, array{title: string, year: string, publisher: string, source: string, url: ?string}>
     */
    private function mapBooks(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $books = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $title = $item['title'] ?? $item['name'] ?? null;

            if (! is_string($title) || trim($title) === '') {
                continue;
            }

            $publisher = $item['publisher'] ?? $item['publisherName'] ?? $item['publicationName'] ?? null;

            $books[] = [
                'title' => trim($title),
                'year' => $this->yearString($item['year'] ?? $item['publicationYear'] ?? $item['date'] ?? null),
                'publisher' => is_string($publisher) && trim($publisher) !== '' ? trim($publisher) : 'Tidak dicantumkan',
                'source' => 'SINTA',
                'url' => $this->publicationUrl($item),
            ];
        }

        return $books;
    }

    /**
     * @return array<int, array{title: string, date: string, issuer: string, url: ?string}>
     */
    private function mapIntellectualProperties(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $properties = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $title = $item['title'] ?? $item['name'] ?? $item['ipTitle'] ?? null;

            if (! is_string($title) || trim($title) === '') {
                continue;
            }

            $issuer = $item['issuer']
                ?? $item['institution']
                ?? $item['agency']
                ?? $item['type']
                ?? $item['ipType']
                ?? $item['publisher']
                ?? null;

            $properties[] = [
                'title' => trim($title),
                'date' => $this->dateString(
                    $item['date']
                        ?? $item['registrationDate']
                        ?? $item['registeredAt']
                        ?? $item['grantedDate']
                        ?? $item['year']
                        ?? null,
                ),
                'issuer' => is_string($issuer) ? trim($issuer) : '',
                'url' => $this->publicationUrl($item),
            ];
        }

        return $properties;
    }

    /**
     * @return array<int, array{title: string, year: string, scheme: string, leader: string, fund: string}>
     */
    private function mapGrants(mixed $items): array
    {
        if (! is_array($items)) {
            return [];
        }

        $grants = [];

        foreach ($items as $item) {
            if (! is_array($item)) {
                continue;
            }

            $title = $item['title'] ?? $item['name'] ?? null;

            if (! is_string($title) || trim($title) === '') {
                continue;
            }

            $scheme = $item['scheme'] ?? $item['schema'] ?? $item['program'] ?? null;
            $leader = $item['leader'] ?? $item['leaderName'] ?? $item['ketua'] ?? null;
            $amount = $item['fundAmount'] ?? $item['fund'] ?? $item['budget'] ?? null;

            $grants[] = [
                'title' => trim($title),
                'year' => $this->yearString($item['year'] ?? $item['date'] ?? null),
                'scheme' => is_string($scheme) && trim($scheme) !== '' ? trim($scheme) : '',
                'leader' => is_string($leader) && trim($leader) !== '' ? trim($leader) : '',
                'fund' => is_numeric($amount) ? (string) (int) $amount : '',
            ];
        }

        return $grants;
    }

    /**
     * Fetch only the author's bidang keahlian / subjects from SINTA (1 lightweight request).
     *
     * @return array<int, string>
     */
    public function fetchExpertise(string $authorId): array
    {
        if (! ctype_digit($authorId)) {
            throw new SintaApiException('SINTA ID harus berupa angka.');
        }

        $apiKey = config('services.zapi.key');

        if (! is_string($apiKey) || trim($apiKey) === '') {
            throw new SintaApiException('API key belum diatur. Tambahkan ZAPI_API_KEY ke file .env.');
        }

        $data = $this->fetchPage($authorId, 'scopus', 'Bidang Keahlian', trim($apiKey), 1);

        return $this->extractExpertise($data);
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array<int, string>
     */
    private function extractExpertise(array $data): array
    {
        $sources = [
            $data['subjects'] ?? null,
            $data['subject'] ?? null,
            $data['expertise'] ?? null,
            $data['researchInterests'] ?? null,
            $data['research_interests'] ?? null,
            $data['fields'] ?? null,
            $data['topics'] ?? null,
        ];

        if (is_array($data['profile'] ?? null)) {
            $profile = $data['profile'];
            $sources[] = $profile['subjects'] ?? null;
            $sources[] = $profile['subject'] ?? null;
            $sources[] = $profile['expertise'] ?? null;
            $sources[] = $profile['researchInterests'] ?? null;
            $sources[] = $profile['research_interests'] ?? null;
        }

        $result = [];
        $seen = [];

        foreach ($sources as $raw) {
            if (is_string($raw) && trim($raw) !== '') {
                $parts = preg_split('/\r\n|\r|\n|,|;/', $raw) ?: [$raw];
                foreach ($parts as $part) {
                    $label = trim($part);
                    $key = mb_strtolower($label);
                    if ($label !== '' && ! isset($seen[$key])) {
                        $seen[$key] = true;
                        $result[] = $label;
                    }
                }

                continue;
            }

            if (! is_array($raw)) {
                continue;
            }

            foreach ($raw as $item) {
                $label = null;

                if (is_string($item)) {
                    $label = trim($item);
                } elseif (is_array($item)) {
                    $candidate = $item['name'] ?? $item['title'] ?? $item['subject'] ?? $item['label'] ?? null;
                    if (is_string($candidate)) {
                        $label = trim($candidate);
                    }
                }

                if ($label === null || $label === '') {
                    continue;
                }

                $key = mb_strtolower($label);
                if (! isset($seen[$key])) {
                    $seen[$key] = true;
                    $result[] = $label;
                }
            }
        }

        return $result;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function publicationUrl(array $item): ?string
    {
        $url = $this->webUrl($item['publicationUrl'] ?? $item['journalUrl'] ?? null);

        if ($url !== null) {
            return $url;
        }

        $doi = $item['doi'] ?? null;

        if (is_string($doi) && trim($doi) !== '') {
            $url = $this->webUrl('https://doi.org/'.ltrim(trim($doi), '/'));

            if ($url !== null) {
                return $url;
            }
        }

        return $this->webUrl($item['url'] ?? null);
    }

    private function googleScholarSearchUrl(string $title): string
    {
        return 'https://scholar.google.com/scholar?q='.rawurlencode($title);
    }

    private function fetchView(string $authorId, string $view, string $source, string $apiKey): array
    {
        $firstData = null;
        $items = [];
        $seen = [];
        $page = 1;
        $pagesFetched = 0;
        $paginationLimited = false;

        while ($pagesFetched < self::MAX_PAGES_PER_VIEW) {
            $data = $this->fetchPage($authorId, $view, $source, $apiKey, $page);
            $pagesFetched++;
            $firstData ??= $data;
            $pageItems = $data['items'] ?? [];

            if (! is_array($pageItems) || $pageItems === []) {
                break;
            }

            $newItems = 0;

            foreach ($pageItems as $item) {
                $identity = $this->itemIdentity($item);

                if (isset($seen[$identity])) {
                    continue;
                }

                $seen[$identity] = true;
                $items[] = $item;
                $newItems++;
            }

            if ($newItems === 0 || ($data['hasMore'] ?? null) === false) {
                break;
            }

            $pageSize = filter_var($data['limit'] ?? 10, FILTER_VALIDATE_INT);
            $hasMore = $data['hasMore'] ?? null;

            if ($hasMore !== true && $pageSize !== false && count($pageItems) < $pageSize) {
                break;
            }

            $nextPage = filter_var($data['nextPage'] ?? ($page + 1), FILTER_VALIDATE_INT);

            if ($nextPage === false || $nextPage <= $page) {
                break;
            }

            if ($pagesFetched === self::MAX_PAGES_PER_VIEW) {
                $paginationLimited = true;

                break;
            }

            $page = $nextPage;
        }

        if ($firstData === null) {
            throw new SintaApiException("ZAPI tidak mengembalikan data untuk {$source}.");
        }

        $firstData['items'] = $items;
        $firstData['_pagination_limited'] = $paginationLimited;
        $firstData['_pages_fetched'] = $pagesFetched;

        return $firstData;
    }

    private function fetchPage(string $authorId, string $view, string $source, string $apiKey, int $page): array
    {
        try {
            $response = Http::acceptJson()
                ->withHeaders(['x-api-key' => $apiKey])
                ->timeout(20)
                ->get(rtrim(config('services.zapi.base_url'), '/')."/v1/research:sinta/author/{$authorId}", [
                    'view' => $view,
                    'page' => $page,
                ]);
        } catch (ConnectionException) {
            throw new SintaApiException("Tidak dapat terhubung ke ZAPI untuk mengambil data {$source}. Periksa koneksi internet lalu coba lagi.");
        }

        if ($response->status() === 401 || $response->status() === 403) {
            throw new SintaApiException('ZAPI menolak permintaan. Periksa API key dan akses paket akun Anda.');
        }

        if ($response->status() === 429) {
            throw new SintaApiException('Batas penggunaan ZAPI tercapai. Coba lagi setelah kuota tersedia.');
        }

        if (! $response->successful()) {
            throw new SintaApiException("ZAPI gagal mengambil data {$source} (HTTP {$response->status()}).");
        }

        $data = $response->json('data');

        if (! is_array($data)) {
            throw new SintaApiException("Format data {$source} dari ZAPI tidak sesuai.");
        }

        return $data;
    }

    /**
     * @param  array<string, mixed>  $item
     */
    private function itemIdentity(mixed $item): string
    {
        if (! is_array($item)) {
            return hash('sha256', serialize($item));
        }

        $title = $item['title'] ?? $item['name'] ?? $item['ipTitle'] ?? null;

        if (is_string($title) && trim($title) !== '') {
            return $this->publicationIdentity(
                $item['doi'] ?? null,
                $title,
                $this->yearString($item['year'] ?? $item['publicationYear'] ?? $item['date'] ?? null),
            );
        }

        return hash('sha256', json_encode($item) ?: serialize($item));
    }

    private function publicationIdentity(mixed $doi, string $title, string $year): string
    {
        if (is_string($doi) && trim($doi) !== '') {
            $doi = preg_replace('~^https?://(?:dx\.)?doi\.org/~i', '', trim($doi));
            $doi = preg_replace('/^doi:\s*/i', '', $doi ?? '');

            if ($doi !== '') {
                return 'doi:'.mb_strtolower(rtrim($doi, '.'));
            }
        }

        $normalizedTitle = preg_replace('/\s+/u', ' ', trim($title)) ?? trim($title);

        return 'title:'.mb_strtolower($normalizedTitle).'|'.$year;
    }

    private function yearString(mixed $value): string
    {
        if (! is_string($value) && ! is_int($value)) {
            return '';
        }

        if (! preg_match('/(?:19|20|21)\d{2}/', (string) $value, $matches)) {
            return '';
        }

        return $matches[0];
    }

    private function dateString(mixed $value): string
    {
        if (! is_string($value) && ! is_int($value)) {
            return '';
        }

        $value = trim((string) $value);

        if (preg_match('/^(?:19|20|21)\d{2}$/', $value)) {
            return $value;
        }

        if (preg_match('/^((?:19|20|21)\d{2}-\d{2}-\d{2})/', $value, $matches)) {
            return $matches[1];
        }

        return $this->yearString($value);
    }

    private function integerMetric(mixed $value): ?int
    {
        return is_numeric($value) ? (int) $value : null;
    }

    private function webUrl(mixed $url): ?string
    {
        if (! is_string($url) || ! filter_var($url, FILTER_VALIDATE_URL)) {
            return null;
        }

        return in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true) ? $url : null;
    }
}
