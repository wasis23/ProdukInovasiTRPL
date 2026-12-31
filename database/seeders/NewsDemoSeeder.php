<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class NewsDemoSeeder extends Seeder
{
    public function run(): void
    {
        Storage::disk('public')->makeDirectory('news');

        $newsItems = [
            [
                'slug' => 'contoh-workshop-pengembangan-aplikasi-web',
                'title' => '[Contoh] Workshop Pengembangan Aplikasi Web Modern',
                'category' => 'Kegiatan',
                'excerpt' => 'Berita dummy untuk preview halaman: mahasiswa berlatih membangun aplikasi web dengan alur kerja pengembangan yang terstruktur.',
                'content' => '<p><strong>Ini adalah konten berita dummy</strong> untuk melihat tampilan halaman berita D4 TRPL.</p><p>Dalam contoh kegiatan ini, peserta mempelajari tahapan pengembangan aplikasi web, mulai dari merancang kebutuhan pengguna, menyusun antarmuka, hingga menguji fitur.</p><h2>Materi kegiatan</h2><ul><li>Pengenalan alur kerja pengembangan web.</li><li>Praktik membangun antarmuka responsif.</li><li>Diskusi pengujian dan pemeliharaan aplikasi.</li></ul><p>Konten ini hanya data contoh dan dapat diganti melalui panel admin.</p>',
                'days_ago' => 2,
                'cover_label' => 'WEB WORKSHOP',
                'cover_colors' => ['#7f1d1d', '#dc2626'],
            ],
            [
                'slug' => 'contoh-pameran-proyek-akhir-mahasiswa',
                'title' => '[Contoh] Pameran Proyek Akhir Mahasiswa TRPL',
                'category' => 'Kegiatan',
                'excerpt' => 'Berita dummy tentang pameran karya mahasiswa yang menampilkan aplikasi, solusi IoT, dan inovasi digital.',
                'content' => '<p><strong>Ini adalah konten berita dummy</strong> untuk contoh publikasi kegiatan kampus.</p><p>Pameran proyek akhir menjadi ruang bagi mahasiswa untuk memperkenalkan proses dan hasil karya mereka kepada pengunjung. Setiap tim menjelaskan latar belakang masalah, teknologi yang digunakan, serta manfaat solusi yang dikembangkan.</p><h2>Ragam karya</h2><p>Contoh karya yang ditampilkan meliputi aplikasi layanan, dashboard informasi, dan purwarupa Internet of Things.</p><p>Konten ini hanya data contoh dan dapat diganti melalui panel admin.</p>',
                'days_ago' => 5,
                'cover_label' => 'TRPL PROJECT EXPO',
                'cover_colors' => ['#1e3a8a', '#2563eb'],
            ],
            [
                'slug' => 'contoh-seminar-karier-teknologi-digital',
                'title' => '[Contoh] Seminar Karier di Bidang Teknologi Digital',
                'category' => 'Informasi',
                'excerpt' => 'Berita dummy untuk preview informasi seputar pengembangan karier dan kompetensi di industri teknologi.',
                'content' => '<p><strong>Ini adalah konten berita dummy</strong> yang dapat digunakan untuk melihat tampilan artikel.</p><p>Seminar ini membahas beragam jalur karier di bidang teknologi digital, kompetensi yang dibutuhkan, dan cara menyiapkan portofolio yang relevan.</p><h2>Topik pembahasan</h2><ul><li>Mengenali peran dalam tim pengembangan perangkat lunak.</li><li>Menyusun portofolio proyek.</li><li>Mengembangkan kebiasaan belajar berkelanjutan.</li></ul><p>Konten ini hanya data contoh dan dapat diganti melalui panel admin.</p>',
                'days_ago' => 8,
                'cover_label' => 'DIGITAL CAREER',
                'cover_colors' => ['#115e59', '#0d9488'],
            ],
            [
                'slug' => 'contoh-pengumuman-presentasi-proyek',
                'title' => '[Contoh] Jadwal Presentasi Proyek Mahasiswa',
                'category' => 'Pengumuman',
                'excerpt' => 'Berita dummy berupa contoh pengumuman informasi jadwal presentasi proyek mahasiswa.',
                'content' => '<p><strong>Ini adalah konten pengumuman dummy.</strong> Informasi berikut hanya contoh untuk mengisi halaman berita.</p><p>Mahasiswa dapat menggunakan pengumuman ini sebagai gambaran informasi yang biasanya dibagikan melalui website program studi, seperti jadwal presentasi, persiapan dokumen, dan ketentuan teknis.</p><h2>Persiapan presentasi</h2><ul><li>Siapkan ringkasan proyek dan bahan presentasi.</li><li>Pastikan demonstrasi aplikasi dapat dijalankan.</li><li>Periksa kembali perangkat dan berkas pendukung.</li></ul><p>Konten ini hanya data contoh dan dapat diganti melalui panel admin.</p>',
                'days_ago' => 12,
                'cover_label' => 'PROJECT SHOWCASE',
                'cover_colors' => ['#78350f', '#d97706'],
            ],
        ];

        foreach ($newsItems as $newsItem) {
            $daysAgo = $newsItem['days_ago'];
            $coverLabel = $newsItem['cover_label'];
            $coverColors = $newsItem['cover_colors'];
            unset($newsItem['days_ago']);
            unset($newsItem['cover_label']);
            unset($newsItem['cover_colors']);

            $news = News::firstOrCreate(
                ['slug' => $newsItem['slug']],
                array_merge($newsItem, [
                    'is_published' => true,
                    'published_at' => now()->subDays($daysAgo),
                ]),
            );

            if (! $news->cover_image) {
                $news->update([
                    'cover_image' => $this->createCoverImage($news->slug, $coverLabel, $coverColors),
                ]);
            }
        }
    }

    /**
     * @param  array{0: string, 1: string}  $colors
     */
    private function createCoverImage(string $slug, string $label, array $colors): string
    {
        $relativePath = "news/{$slug}.jpg";
        $disk = Storage::disk('public');

        if ($disk->exists($relativePath)) {
            return $relativePath;
        }

        $width = 1200;
        $height = 675;
        $image = imagecreatetruecolor($width, $height);
        $start = $this->allocateColor($image, $colors[0]);
        $end = $this->allocateColor($image, $colors[1]);
        $startRgb = imagecolorsforindex($image, $start);
        $endRgb = imagecolorsforindex($image, $end);

        for ($x = 0; $x < $width; $x++) {
            $ratio = $x / ($width - 1);
            $color = imagecolorallocate(
                $image,
                (int) ($startRgb['red'] * (1 - $ratio) + $endRgb['red'] * $ratio),
                (int) ($startRgb['green'] * (1 - $ratio) + $endRgb['green'] * $ratio),
                (int) ($startRgb['blue'] * (1 - $ratio) + $endRgb['blue'] * $ratio),
            );
            imageline($image, $x, 0, $x, $height, $color);
        }

        $white = imagecolorallocate($image, 255, 255, 255);
        $accent = imagecolorallocatealpha($image, 255, 255, 255, 108);
        imagefilledellipse($image, 980, 110, 340, 340, $accent);
        imagefilledellipse($image, 1080, 620, 480, 480, $accent);
        imagefilledrectangle($image, 72, 76, 80, 148, $white);
        imagestring($image, 5, 104, 78, 'D4 TRPL  /  BERITA', $white);
        imagestring($image, 5, 72, 250, $label, $white);
        imagestring($image, 4, 72, 292, 'INOVASI  -  KOLABORASI  -  TEKNOLOGI', $white);

        $saved = imagejpeg($image, $disk->path($relativePath), 88);
        imagedestroy($image);

        if (! $saved) {
            throw new \RuntimeException("Unable to create demo news cover: {$relativePath}");
        }

        return $relativePath;
    }

    private function allocateColor(\GdImage $image, string $hex): int
    {
        return imagecolorallocate(
            $image,
            hexdec(substr($hex, 1, 2)),
            hexdec(substr($hex, 3, 2)),
            hexdec(substr($hex, 5, 2)),
        );
    }
}
