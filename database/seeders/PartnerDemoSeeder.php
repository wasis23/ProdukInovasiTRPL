<?php

namespace Database\Seeders;

use App\Models\Partner;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class PartnerDemoSeeder extends Seeder
{
    public function run(): void
    {
        $logos = [
            ['name' => 'Demo Mitra 01', 'number' => '01', 'color' => '#9d2020', 'light' => '#f4dddd'],
            ['name' => 'Demo Mitra 02', 'number' => '02', 'color' => '#0f766e', 'light' => '#ccfbf1'],
            ['name' => 'Demo Mitra 03', 'number' => '03', 'color' => '#1d4ed8', 'light' => '#dbeafe'],
            ['name' => 'Demo Mitra 04', 'number' => '04', 'color' => '#7c3aed', 'light' => '#ede9fe'],
            ['name' => 'Demo Mitra 05', 'number' => '05', 'color' => '#c2410c', 'light' => '#ffedd5'],
        ];

        foreach ($logos as $index => $logo) {
            $path = 'partners/demo-mitra-' . $logo['number'] . '.svg';
            $svg = <<<SVG
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 360 120" role="img" aria-label="{$logo['name']}">
                    <rect x="16" y="16" width="88" height="88" rx="26" fill="{$logo['light']}"/>
                    <circle cx="60" cy="60" r="26" fill="{$logo['color']}"/>
                    <text x="60" y="67" text-anchor="middle" font-family="Arial, sans-serif" font-size="19" font-weight="700" fill="#ffffff">{$logo['number']}</text>
                    <text x="126" y="57" font-family="Arial, sans-serif" font-size="23" font-weight="700" letter-spacing="1" fill="{$logo['color']}">DEMO MITRA</text>
                    <text x="126" y="82" font-family="Arial, sans-serif" font-size="13" font-weight="600" letter-spacing="2" fill="#75615f">CONTOH LOGO</text>
                </svg>
                SVG;

            if (! Storage::disk('public')->exists($path) && ! Storage::disk('public')->put($path, $svg)) {
                throw new \RuntimeException("Unable to create demo partner logo: {$path}");
            }

            Partner::firstOrCreate(
                ['name' => $logo['name']],
                [
                    'logo_path' => $path,
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }
}
