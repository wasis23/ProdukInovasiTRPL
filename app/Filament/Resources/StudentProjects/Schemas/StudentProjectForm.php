<?php

namespace App\Filament\Resources\StudentProjects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class StudentProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Informasi Project')
                            ->description('Detail karya atau tugas akhir mahasiswa TRPL.')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Judul Project')
                                    ->required()
                                    ->placeholder('Contoh: Sistem Monitoring Smart Farming')
                                    ->columnSpanFull(),
                                TextInput::make('student_name')
                                    ->label('Nama Mahasiswa / Tim')
                                    ->required()
                                    ->placeholder('Contoh: Andi, Budi, Citra'),
                                TextInput::make('angkatan')
                                    ->label('Angkatan / Tahun')
                                    ->placeholder('Contoh: 2024'),
                                TextInput::make('category')
                                    ->label('Kategori')
                                    ->placeholder('Contoh: Web App, Mobile, IoT, AI')
                                    ->columnSpanFull(),
                                Textarea::make('description')
                                    ->label('Deskripsi Project')
                                    ->rows(5)
                                    ->placeholder('Jelaskan secara singkat tentang fitur dan tujuan project ini...')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Visual & Tautan')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Gambar / Screenshot Project')
                                    ->image()
                                    ->imageEditor()
                                    ->disk('public')
                                    ->directory('student-projects')
                                    ->helperText('Rekomendasi rasio landscape 16:9.'),
                                TextInput::make('demo_url')
                                    ->label('Link Demo / Repository')
                                    ->url()
                                    ->prefixIcon('heroicon-o-link')
                                    ->placeholder('https://github.com/...'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }
}
