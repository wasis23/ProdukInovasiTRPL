<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Informasi Produk')
                            ->description('Detail utama produk inovasi Teaching Factory (Tefa).')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Nama Produk')
                                    ->required()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn ($set, ?string $state) => $set('slug', Str::slug($state ?? '')))
                                    ->placeholder('Contoh: Smart Farming Monitoring System')
                                    ->columnSpanFull(),
                                TextInput::make('price')
                                    ->label('Harga (Rupiah)')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->placeholder('Contoh: 120000')
                                    ->helperText('Kosongkan jika harga perlu dikonfirmasi.')
                                    ->prefix('Rp'),
                                TextInput::make('price_unit')
                                    ->label('Satuan Harga')
                                    ->maxLength(80)
                                    ->placeholder('Contoh: per unit, per proyek, per lisensi'),
                                RichEditor::make('description')
                                    ->label('Deskripsi & Standar Mutu')
                                    ->required()
                                    ->columnSpanFull(),
                                RichEditor::make('technical_specifications')
                                    ->label('Spesifikasi Teknis')
                                    ->columnSpanFull(),
                                RichEditor::make('order_shipping_info')
                                    ->label('Alur Pemesanan & Pengiriman')
                                    ->helperText('Isi petunjuk pemesanan, kustomisasi, pengiriman, atau penyerahan layanan.')
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Galeri Gambar (IoT & Games)')
                            ->description('Unggah tangkapan layar, mock-up, atau foto hardware. Kamu bisa drag-and-drop untuk mengurutkan.')
                            ->schema([
                                Repeater::make('images')
                                    ->hiddenLabel()
                                    ->relationship('images')
                                    ->schema([
                                        FileUpload::make('image_path')
                                            ->label('File Gambar')
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('products')
                                            ->required(),
                                    ])
                                    ->grid(3)
                                    ->addActionLabel('Tambah Gambar')
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Kategori & URL')
                            ->schema([
                                Select::make('category_id')
                                    ->label('Kategori Produk')
                                    ->relationship('category', 'name')
                                    ->required()
                                    ->native(false)
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Pilih kategori'),
                                TextInput::make('slug')
                                    ->label('Slug URL')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->helperText('Otomatis dibuat dari nama produk.'),
                                Toggle::make('show_in_slider')
                                    ->label('Tampilkan di Slider Tefa')
                                    ->default(false)
                                    ->helperText('Aktifkan jika produk ini ingin muncul di hero slider halaman /tefa.'),
                            ]),

                        Section::make('Video & Demo')
                            ->schema([
                                TextInput::make('youtube_url')
                                    ->label('Video URL (YouTube / TikTok / Instagram)')
                                    ->url()
                                    ->prefixIcon('heroicon-o-play-circle')
                                    ->placeholder('https://www.youtube.com/watch?v=...')
                                    ->helperText('Opsional. Mendukung link YouTube, Shorts, TikTok, atau Instagram Reels/Post.'),
                                TextInput::make('live_preview_url')
                                    ->label('Link Live Preview / Demo')
                                    ->url()
                                    ->prefixIcon('heroicon-o-globe-alt')
                                    ->placeholder('https://...')
                                    ->helperText('Opsional. Isi jika produk memiliki tautan demo langsung.'),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(['lg' => 3]);
    }
}
