<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProductOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $heading = 'Ringkasan Produk Tefa';

    protected ?string $description = 'Statistik produk inovasi berdasarkan kategori.';

    protected function getStats(): array
    {
        $totalProducts = Product::count();
        $totalWebsite = Product::whereHas('category', fn ($query) => $query->where('slug', 'website'))->count();
        $totalIoT = Product::whereHas('category', fn ($query) => $query->where('slug', 'iot'))->count();
        $totalGames = Product::whereHas('category', fn ($query) => $query->where('slug', 'games'))->count();

        return [
            Stat::make('Total Produk', $totalProducts)
                ->description('Semua produk inovasi Tefa')
                ->descriptionIcon('heroicon-m-cube')
                ->color('primary'),
            Stat::make('Produk Website', $totalWebsite)
                ->description('Aplikasi berbasis web')
                ->descriptionIcon('heroicon-m-globe-alt')
                ->color('success'),
            Stat::make('Produk IoT', $totalIoT)
                ->description('Hardware & Internet of Things')
                ->descriptionIcon('heroicon-m-cpu-chip')
                ->color('warning'),
            Stat::make('Produk Games', $totalGames)
                ->description('Game interaktif')
                ->descriptionIcon('heroicon-m-puzzle-piece')
                ->color('info'),
        ];
    }
}
