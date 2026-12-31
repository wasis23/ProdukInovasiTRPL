<?php

namespace App\Filament\Widgets;

use App\Models\Dosen;
use App\Models\News;
use App\Models\Partner;
use App\Models\StudentProject;
use App\Models\Testimonial;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Ringkasan Konten Website';

    protected ?string $description = 'Jumlah data aktif yang ditampilkan di portal publik TRPL.';

    protected function getStats(): array
    {
        $publishedNews = News::where('is_published', true)->count();
        $totalNews = News::count();
        $activePartners = Partner::where('is_active', true)->count();

        return [
            Stat::make('Project Mahasiswa', StudentProject::count())
                ->description('Karya & tugas akhir mahasiswa')
                ->descriptionIcon('heroicon-m-rocket-launch')
                ->color('info'),
            Stat::make('Dosen', Dosen::count())
                ->description('Profil dosen terdaftar')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),
            Stat::make('Berita Terbit', "{$publishedNews} / {$totalNews}")
                ->description('Artikel publikasi & informasi')
                ->descriptionIcon('heroicon-m-newspaper')
                ->color('success'),
            Stat::make('Mitra Aktif', $activePartners)
                ->description(Testimonial::count() . ' kata alumni ditampilkan')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('warning'),
        ];
    }
}
