<?php

namespace App\Filament\Resources\SliderImages\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Slider;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SliderImageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Gambar Banner Slider')
                            ->description('Gunakan gambar landscape berkualitas tinggi agar tampilan beranda tajam.')
                            ->schema([
                                FileUpload::make('image_path')
                                    ->hiddenLabel()
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('slider')
                                    ->required()
                                    ->helperText('Rekomendasi ukuran: 1920 x 820 piksel (Rasio 21:9).'),
                            ]),

                        Section::make('Teks Overlay (Opsional)')
                            ->description('Ditampilkan di atas gambar slide pada halaman beranda.')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Slider')
                                    ->placeholder('Masukkan judul gambar/slide...'),
                                Textarea::make('description')
                                    ->label('Deskripsi Singkat')
                                    ->rows(3)
                                    ->placeholder('Masukkan deskripsi singkat slide...'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Titik Fokus Gambar')
                            ->description('Atur area utama gambar yang tetap terlihat saat layar menyempit.')
                            ->schema([
                                Slider::make('focus_x')
                                    ->label('Horisontal (X)')
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(50)
                                    ->helperText('0% (Kiri) · 50% (Tengah) · 100% (Kanan)'),
                                Slider::make('focus_y')
                                    ->label('Vertikal (Y)')
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(50)
                                    ->helperText('0% (Atas) · 50% (Tengah) · 100% (Bawah)'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }
}
