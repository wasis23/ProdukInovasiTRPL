<?php

namespace App\Filament\Resources\Testimonials\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TestimonialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Profil & Kata Alumni')
                    ->description('Testimoni alumni yang tampil pada carousel halaman beranda.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Alumni')
                            ->required()
                            ->placeholder('Nama lengkap beserta gelar'),
                        TextInput::make('profession')
                            ->label('Pekerjaan / Jabatan')
                            ->required()
                            ->placeholder('Contoh: Software Engineer di PT. XYZ'),
                        Textarea::make('content')
                            ->label('Isi Testimoni')
                            ->required()
                            ->rows(5)
                            ->placeholder('Masukkan testimoni atau kutipan dari alumni...')
                            ->columnSpanFull(),
                    ])
                    ->columns(2)
                    ->columnSpan(['lg' => 2]),

                Section::make('Foto Alumni')
                    ->schema([
                        FileUpload::make('photo_path')
                            ->hiddenLabel()
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('testimonials')
                            ->helperText('Gunakan rasio 1:1 (square) untuk hasil terbaik.'),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }
}
