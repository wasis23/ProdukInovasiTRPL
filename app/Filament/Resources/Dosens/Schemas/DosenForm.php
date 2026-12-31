<?php

namespace App\Filament\Resources\Dosens\Schemas;

use App\Services\SintaApiException;
use App\Services\SintaApiService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DosenForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('DosenTabs')
                    ->tabs([
                        Tab::make('Profil & Foto')
                            ->icon('heroicon-o-user-circle')
                            ->schema([
                                Section::make('Identitas Utama')
                                    ->description('Informasi dasar dosen yang tampil pada halaman daftar dan detail dosen.')
                                    ->schema([
                                        TextInput::make('name')
                                            ->label('Nama Lengkap & Gelar')
                                            ->required()
                                            ->placeholder('Contoh: Dr. Budi Santoso, S.Kom., M.Kom.')
                                            ->columnSpanFull(),
                                        TextInput::make('nidn')
                                            ->label('NIDN')
                                            ->placeholder('Contoh: 0012345678'),
                                        TextInput::make('jabatan')
                                            ->label('Jabatan Fungsional')
                                            ->placeholder('Contoh: Asisten Ahli / Lektor / Lektor Kepala'),
                                        Textarea::make('keahlian')
                                            ->label('Bidang Keahlian')
                                            ->rows(3)
                                            ->placeholder("Satu bidang per baris, contoh:\nINFORMATION SYSTEMS,\nHUMAN-COMPUTER INTERACTION")
                                            ->helperText('Tekan Enter untuk menambah koma (,) otomatis dan pindah baris. Bisa juga diisi otomatis dari SINTA ID.')
                                            ->extraInputAttributes([
                                                'x-on:keydown.enter.prevent' => "const el = \$el; const pos = el.selectionStart; const end = el.selectionEnd; const before = el.value.slice(0, pos); const after = el.value.slice(end); const lineStart = before.lastIndexOf('\\n') + 1; const currentLine = before.slice(lineStart).trimEnd(); const insert = (currentLine.length > 0 && !currentLine.endsWith(',')) ? ',\\n' : '\\n'; const next = before.trimEnd() + insert; el.value = next + after; el.selectionStart = el.selectionEnd = next.length; el.dispatchEvent(new Event('input', { bubbles: true }));",
                                            ])
                                            ->hintAction(
                                                Action::make('syncKeahlianSinta')
                                                    ->label('Ambil dari SINTA')
                                                    ->icon('heroicon-o-arrow-path')
                                                    ->action(function (Get $get, Set $set, $livewire): void {
                                                        self::syncSintaExpertise($get('sinta_id'), $set, $livewire);
                                                    }),
                                            )
                                            ->columnSpanFull(),
                                    ])
                                    ->columns(2)
                                    ->columnSpan(['lg' => 2]),

                                Section::make('Foto Profil')
                                    ->description('Gunakan foto formal rasio 1:1.')
                                    ->schema([
                                        FileUpload::make('photo')
                                            ->label('Foto Dosen')
                                            ->image()
                                            ->imageEditor()
                                            ->disk('public')
                                            ->directory('dosens')
                                            ->helperText('Rekomendasi rasio 1:1 (square).'),
                                    ])
                                    ->columnSpan(['lg' => 1]),
                            ])
                            ->columns(['lg' => 3]),

                        Tab::make('Pendidikan & Mengajar')
                            ->icon('heroicon-o-academic-cap')
                            ->schema([
                                Section::make('Latar Belakang & Kompetensi')
                                    ->schema([
                                        Repeater::make('education_background')
                                            ->label('Latar Belakang Pendidikan')
                                            ->schema([
                                                TextInput::make('text')
                                                    ->label('Riwayat Pendidikan')
                                                    ->required()
                                                    ->placeholder('Contoh: Doctor, Teknik Elektro, UGM, Indonesia, 2015 - 2020'),
                                            ])
                                            ->itemLabel(fn(array $state): ?string => $state['text'] ?? 'Riwayat Pendidikan')
                                            ->addActionLabel('Tambah Pendidikan')
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),

                                        Repeater::make('certifications')
                                            ->label('Kompetensi / Sertifikasi')
                                            ->schema([
                                                TextInput::make('text')
                                                    ->label('Nama Sertifikasi')
                                                    ->required()
                                                    ->placeholder('Contoh: Sertifikat Pendidik, 2021'),
                                            ])
                                            ->itemLabel(fn(array $state): ?string => $state['text'] ?? 'Sertifikasi')
                                            ->addActionLabel('Tambah Sertifikasi')
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),

                                        Repeater::make('research_interests')
                                            ->label('Minat Penelitian')
                                            ->schema([
                                                TextInput::make('text')
                                                    ->label('Minat Penelitian')
                                                    ->required()
                                                    ->placeholder('Contoh: Machine Learning untuk kesehatan'),
                                            ])
                                            ->itemLabel(fn(array $state): ?string => $state['text'] ?? 'Minat Penelitian')
                                            ->addActionLabel('Tambah Minat Penelitian')
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Mata Kuliah Diampu')
                                    ->schema([
                                        Repeater::make('courses')
                                            ->label('Daftar Mata Kuliah')
                                            ->schema([
                                                TextInput::make('name')->label('Nama Mata Kuliah')->required(),
                                                TextInput::make('code')->label('Kode'),
                                                TextInput::make('credits')->label('SKS')->numeric()->minValue(0),
                                            ])
                                            ->columns(3)
                                            ->itemLabel(fn(array $state): ?string => $state['name'] ?? 'Mata Kuliah')
                                            ->addActionLabel('Tambah Mata Kuliah')
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('SINTA & Publikasi')
                            ->icon('heroicon-o-book-open')
                            ->schema([
                                Section::make('Sinkronisasi & Skor SINTA')
                                    ->description('Masukkan SINTA ID lalu klik tombol refresh untuk memuat otomatis skor, H-index, jurnal, buku, HKI, dan hibah.')
                                    ->schema([
                                        TextInput::make('sinta_id')
                                            ->label('Sinta ID')
                                            ->helperText('ID angka profil SINTA.')
                                            ->placeholder('Contoh: 6022806')
                                            ->suffixAction(
                                                Action::make('syncSinta')
                                                    ->label('Ambil data SINTA')
                                                    ->icon('heroicon-o-arrow-path')
                                                    ->action(function (Get $get, Set $set, $livewire): void {
                                                        self::syncSintaData($get('sinta_id'), $set, $livewire);
                                                    }),
                                            ),
                                        TextInput::make('sinta_score')
                                            ->label('Sinta Score')
                                            ->numeric()
                                            ->minValue(0)
                                            ->placeholder('Otomatis dari Sistem')
                                            ->disabled()
                                            ->dehydrated(),

                                        TextInput::make('google_scholar_h_index')
                                            ->label('H-Index Google Scholar')
                                            ->numeric()
                                            ->minValue(0)
                                            ->placeholder('Otomatis dari Sistem')
                                            ->disabled()
                                            ->dehydrated(),

                                        TextInput::make('scopus_h_index')
                                            ->label('H-Index Scopus')
                                            ->numeric()
                                            ->minValue(0)
                                            ->placeholder('Otomatis dari Sistem')
                                            ->disabled()
                                            ->dehydrated(),
                                    ])
                                    ->columns(4),

                                Section::make('Publikasi Jurnal')
                                    ->collapsible()
                                    ->schema([
                                        Repeater::make('publications')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextInput::make('title')->label('Judul Publikasi')->required()->columnSpanFull(),
                                                TextInput::make('year')->label('Tahun')->numeric()->integer()->minValue(1900)->maxValue(2100),
                                                TextInput::make('journal')->label('Jurnal / Penerbit')->required(),
                                                TextInput::make('source')->label('Sumber')->placeholder('Contoh: SINTA / SISTER'),
                                                TextInput::make('url')->label('Tautan Publikasi')->url(),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'Publikasi Jurnal')
                                            ->addActionLabel('Tambah Publikasi')
                                            ->collapsible()
                                            ->collapsed()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Publikasi Buku')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        Repeater::make('books')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextInput::make('title')->label('Judul Buku')->required()->columnSpanFull(),
                                                TextInput::make('year')->label('Tahun')->numeric()->integer()->minValue(1900)->maxValue(2100),
                                                TextInput::make('publisher')->label('Penerbit')->required(),
                                                TextInput::make('source')->label('Sumber')->placeholder('Contoh: SINTA'),
                                                TextInput::make('url')->label('Tautan Buku')->url(),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'Buku')
                                            ->addActionLabel('Tambah Buku')
                                            ->collapsible()
                                            ->collapsed()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Kekayaan Intelektual (HKI)')
                                    ->collapsible()
                                    ->collapsed()
                                    ->schema([
                                        Repeater::make('intellectual_properties')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextInput::make('title')->label('Judul HKI')->required()->columnSpanFull(),
                                                TextInput::make('date')->label('Tanggal / Tahun')->placeholder('Contoh: 2025 atau 2025-06-30'),
                                                TextInput::make('issuer')->label('Penerbit / Pemberi Paten'),
                                                TextInput::make('url')->label('Tautan HKI')->url()->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'HKI')
                                            ->addActionLabel('Tambah HKI')
                                            ->collapsible()
                                            ->collapsed()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Penelitian & Pengabdian')
                            ->icon('heroicon-o-beaker')
                            ->schema([
                                Section::make('Hibah')
                                    ->description('Terisi otomatis dari tab researches SINTA. Bisa disesuaikan manual bila perlu.')
                                    ->collapsible()
                                    ->schema([
                                        Repeater::make('grants')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextInput::make('title')->label('Judul Hibah')->required()->columnSpanFull(),
                                                TextInput::make('year')->label('Tahun')->numeric()->integer()->minValue(1900)->maxValue(2100),
                                                TextInput::make('scheme')->label('Skema'),
                                                TextInput::make('leader')->label('Ketua'),
                                                TextInput::make('fund')->label('Dana (angka)')->numeric()->minValue(0),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'Hibah')
                                            ->addActionLabel('Tambah Hibah')
                                            ->collapsible()
                                            ->collapsed()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Penelitian')
                                    ->collapsible()
                                    ->schema([
                                        Repeater::make('researches')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextInput::make('title')->label('Judul Penelitian')->required()->columnSpanFull(),
                                                TextInput::make('year')->label('Tahun')->numeric()->integer()->minValue(1900)->maxValue(2100)->required(),
                                                TextInput::make('institution')->label('Institusi / Mitra'),
                                                TextInput::make('role')->label('Peran')->placeholder('Contoh: Ketua / Anggota')->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'Penelitian')
                                            ->addActionLabel('Tambah Penelitian')
                                            ->collapsible()
                                            ->collapsed()
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Pengabdian kepada Masyarakat')
                                    ->collapsible()
                                    ->schema([
                                        Repeater::make('community_services')
                                            ->hiddenLabel()
                                            ->schema([
                                                TextInput::make('title')->label('Judul Pengabdian')->required()->columnSpanFull(),
                                                TextInput::make('year')->label('Tahun')->numeric()->integer()->minValue(1900)->maxValue(2100)->required(),
                                                TextInput::make('location')->label('Lokasi'),
                                                TextInput::make('role')->label('Peran')->placeholder('Contoh: Ketua / Anggota')->columnSpanFull(),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn(array $state): ?string => $state['title'] ?? 'Pengabdian')
                                            ->addActionLabel('Tambah Pengabdian')
                                            ->collapsible()
                                            ->collapsed()
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('Kontak & Sosmed')
                            ->icon('heroicon-o-envelope')
                            ->schema([
                                Section::make('Informasi Kontak')
                                    ->schema([
                                        TextInput::make('email')
                                            ->label('Email Institusi')
                                            ->email()
                                            ->prefixIcon('heroicon-o-envelope')
                                            ->placeholder('dosen@kampus.ac.id'),
                                        Repeater::make('social_media')
                                            ->label('Media Sosial')
                                            ->schema([
                                                Select::make('platform')
                                                    ->label('Platform')
                                                    ->options([
                                                        'facebook' => 'Facebook',
                                                        'instagram' => 'Instagram',
                                                        'youtube' => 'YouTube',
                                                        'tiktok' => 'TikTok',
                                                        'linkedin' => 'LinkedIn',
                                                    ])
                                                    ->native(false)
                                                    ->required(),
                                                TextInput::make('url')
                                                    ->label('Tautan Profil')
                                                    ->url()
                                                    ->required()
                                                    ->placeholder('https://'),
                                            ])
                                            ->columns(2)
                                            ->itemLabel(fn(array $state): ?string => filled($state['platform'] ?? null) ? ucfirst($state['platform']) : 'Media Sosial')
                                            ->addActionLabel('Tambah Media Sosial')
                                            ->collapsible()
                                            ->reorderable()
                                            ->columnSpanFull(),
                                    ]),
                            ]),
                    ])
                    ->persistTabInQueryString()
                    ->columnSpanFull(),
            ]);
    }

    private static function syncSintaData(mixed $state, Set $set, mixed $livewire = null): void
    {
        if (! is_string($state) || blank($state)) {
            Notification::make()
                ->title('SINTA ID belum diisi')
                ->body('Masukkan ID angka profil SINTA terlebih dahulu.')
                ->danger()
                ->send();

            return;
        }

        if (! ctype_digit($state)) {
            Notification::make()
                ->title('SINTA ID tidak valid')
                ->body('Masukkan ID SINTA berupa angka saja.')
                ->danger()
                ->send();

            return;
        }

        try {
            $profile = app(SintaApiService::class)->fetchAuthor($state);
        } catch (SintaApiException $exception) {
            Notification::make()
                ->title('Data SINTA gagal diambil')
                ->body($exception->getMessage())
                ->danger()
                ->send();

            return;
        }

        if ($profile['keahlian'] !== []) {
            $set('keahlian', implode(",\n", $profile['keahlian']));
        }

        foreach (['sinta_score', 'google_scholar_h_index', 'scopus_h_index'] as $field) {
            if ($profile[$field] !== null) {
                $set($field, $profile[$field]);
            }
        }

        if ($profile['publications'] !== []) {
            $set('publications', $profile['publications']);
        }

        if ($profile['books'] !== []) {
            $set('books', $profile['books']);
        }

        if ($profile['intellectual_properties'] !== []) {
            $set('intellectual_properties', $profile['intellectual_properties']);
        }

        if ($profile['grants'] !== []) {
            $set('grants', $profile['grants']);
        }

        $body = sprintf(
            '%d bidang keahlian, %d publikasi jurnal, %d buku, %d HKI, dan %d hibah dimuat (%d permintaan ZAPI).',
            count($profile['keahlian']),
            count($profile['publications']),
            count($profile['books']),
            count($profile['intellectual_properties']),
            count($profile['grants']),
            $profile['request_count'],
        );

        if ($profile['pagination_limited']) {
            $body .= ' Batas 10 halaman per sumber tercapai; mungkin masih ada data lanjutan.';
        }

        $livewire?->dispatch('form-dirty');

        Notification::make()
            ->title('Data SINTA berhasil diambil')
            ->body($body)
            ->success()
            ->send();
    }

    private static function syncSintaExpertise(mixed $state, Set $set, mixed $livewire = null): void
    {
        if (! is_string($state) || blank($state)) {
            Notification::make()
                ->title('SINTA ID belum diisi')
                ->body('Isi SINTA ID di tab "SINTA & Publikasi" terlebih dahulu.')
                ->danger()
                ->send();

            return;
        }

        if (! ctype_digit($state)) {
            Notification::make()
                ->title('SINTA ID tidak valid')
                ->body('Masukkan ID SINTA berupa angka saja.')
                ->danger()
                ->send();

            return;
        }

        try {
            $subjects = app(SintaApiService::class)->fetchExpertise($state);
        } catch (SintaApiException $exception) {
            Notification::make()
                ->title('Bidang keahlian gagal diambil')
                ->body($exception->getMessage())
                ->danger()
                ->send();

            return;
        }

        if ($subjects === []) {
            Notification::make()
                ->title('Bidang keahlian tidak ditemukan')
                ->body('Data SINTA untuk ID ini belum mencantumkan bidang keahlian/subjects.')
                ->warning()
                ->send();

            return;
        }

        $set('keahlian', implode(",\n", $subjects));
        $livewire?->dispatch('form-dirty');

        Notification::make()
            ->title('Bidang keahlian berhasil diambil')
            ->body(sprintf('%d bidang keahlian dimuat dari SINTA.', count($subjects)))
            ->success()
            ->send();
    }
}
