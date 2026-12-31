<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ManageSettings extends Page implements HasForms
{
    use InteractsWithForms;

    public static function canAccess(): bool
    {
        return auth()->user()?->isSuperAdmin() ?? false;
    }

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|\UnitEnum|null $navigationGroup = 'Pengaturan';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Pengaturan Web';

    protected static ?string $title = 'Pengaturan Website';

    protected string $view = 'filament.pages.manage-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $setting = Setting::getSolo();
        $this->form->fill($setting->toArray());
    }

    public function form(Schema $form): Schema
    {
        return $form
            ->components([
                Section::make('Kontak Teaching Factory (Tefa)')
                    ->description('Nomor telepon / WhatsApp yang digunakan untuk pemesanan atau pertanyaan produk Tefa.')
                    ->schema([
                        TextInput::make('tefa_whatsapp_number')
                            ->label('Nomor Telepon / WhatsApp Tefa')
                            ->tel()
                            ->prefixIcon('heroicon-o-phone')
                            ->placeholder('Contoh: 6281234567890')
                            ->helperText('Gunakan format kode negara tanpa tanda + (contoh: 6281234567890).')
                            ->columnSpanFull(),
                    ]),

                Section::make('Tautan Media Sosial Resmi')
                    ->description('Ditampilkan pada footer dan tautan kontak website publik.')
                    ->schema([
                        TextInput::make('instagram_url')
                            ->label('Link Instagram')
                            ->url()
                            ->prefixIcon('heroicon-o-link')
                            ->placeholder('https://instagram.com/username')
                            ->required(),
                        TextInput::make('tiktok_url')
                            ->label('Link TikTok')
                            ->url()
                            ->prefixIcon('heroicon-o-link')
                            ->placeholder('https://tiktok.com/@username')
                            ->required(),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan Perubahan')
                ->icon('heroicon-o-check')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $setting = Setting::getSolo();
        $state = $this->form->getState();

        $setting->update($state);

        Notification::make()
            ->title('Pengaturan berhasil disimpan!')
            ->success()
            ->send();

        $this->dispatch('changes-saved');
    }
}
