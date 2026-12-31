<?php

namespace App\Filament\Resources\Partners\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PartnerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Mitra Industri')
                    ->description('Kelola identitas mitra, urutan tampil, dan status visibilitas di beranda.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama Mitra')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: PT. Telkom Indonesia')
                            ->columnSpanFull(),
                        TextInput::make('sort_order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->rules(['integer', 'min:0'])
                            ->default(0)
                            ->required()
                            ->helperText('Angka lebih kecil akan tampil lebih dahulu.'),
                        Toggle::make('is_active')
                            ->label('Tampilkan di website')
                            ->default(true)
                            ->inline(false)
                            ->helperText('Nonaktifkan jika sementara tidak ditampilkan.'),
                    ])
                    ->columns(2)
                    ->columnSpan(['lg' => 2]),

                Section::make('Logo Mitra')
                    ->schema([
                        FileUpload::make('logo_path')
                            ->hiddenLabel()
                            ->image()
                            ->imageEditor()
                            ->disk('public')
                            ->directory('partners')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048)
                            ->required()
                            ->helperText('Format JPG, PNG, atau WebP transparan. Maksimal 2 MB.'),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }
}
