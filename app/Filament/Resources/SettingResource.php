<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SettingResource\Pages;
use App\Filament\Support\CompressedImageUpload;
use App\Models\Setting;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SettingResource extends Resource
{
    protected static ?string $model = Setting::class;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Informasi Desa';

    protected static ?string $navigationLabel = 'Pengaturan Desa';

    protected static ?string $modelLabel = 'Pengaturan Desa';

    protected static ?string $pluralModelLabel = 'Pengaturan Desa';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return (bool) auth()->user()?->isAdmin() && ! static::getModel()::query()->exists();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Identitas & Kontak Desa')
                    ->description('Informasi utama yang tampil di halaman Beranda, Profil, Lokasi, dan Kontak.')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nama_desa')
                            ->label('Nama Desa')
                            ->required()
                            ->maxLength(150),
                        Forms\Components\TextInput::make('tagline')
                            ->label('Tagline / Slogan Desa')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\FileUpload::make('logo_desa')
                            ->label('Logo Desa')
                            ->disk('public')
                            ->directory('branding')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/png', 'image/svg+xml', 'image/webp'])
                            ->maxSize(2048)
                            ->imagePreviewHeight('120')
                            ->nullable()
                            ->helperText('Gunakan PNG berlatar transparan atau SVG, minimal 500 piksel (maks. 2 MB).')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('alamat')
                            ->label('Alamat Kantor Desa')
                            ->required()
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('jam_layanan')
                            ->label('Jam Layanan')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp Layanan')
                            ->required()
                            ->maxLength(30)
                            ->regex('/^(?:\+?62|0)8\d{7,12}$/')
                            ->helperText('Contoh: 081234567890 atau 6281234567890.'),
                        Forms\Components\TextInput::make('email')
                            ->label('Email Resmi Desa')
                            ->email()
                            ->required()
                            ->maxLength(150),
                        Forms\Components\TextInput::make('link_peta')
                            ->label('Tautan Google Maps')
                            ->url()
                            ->rules(['url:http,https'])
                            ->required()
                            ->maxLength(1000)
                            ->helperText('Harus diawali http:// atau https://'),
                        Forms\Components\TextInput::make('peta_embed_url')
                            ->label('URL Sematan Peta (Embed Google Maps)')
                            ->url()
                            ->nullable()
                            ->maxLength(1000)
                            ->startsWith(['https://www.google.com/maps/', 'https://maps.google.com/'])
                            ->validationMessages([
                                'starts_with' => 'URL sematan peta wajib diawali https://www.google.com/maps/ atau https://maps.google.com/',
                            ])
                            ->helperText('Tempel hanya isi src dari kode sematan Google Maps/My Maps (diawali https://www.google.com/maps/)')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('facebook_url')
                            ->label('URL Facebook')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->nullable()
                            ->maxLength(500)
                            ->placeholder('https://facebook.com/...'),
                        Forms\Components\TextInput::make('instagram_url')
                            ->label('URL Instagram')
                            ->url()
                            ->rules(['nullable', 'url:http,https'])
                            ->nullable()
                            ->maxLength(500)
                            ->placeholder('https://instagram.com/...'),
                        CompressedImageUpload::make('banner_foto', 'settings', 1600, 900)
                            ->label('Banner Foto Beranda')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Sambutan Kepala Desa')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('sambutan_judul')
                            ->label('Judul Sambutan')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('sambutan_nama')
                            ->label('Nama Pejabat Penyambut')
                            ->maxLength(150),
                        Forms\Components\TextInput::make('sambutan_jabatan')
                            ->label('Jabatan')
                            ->maxLength(150),
                        CompressedImageUpload::make('sambutan_foto', 'settings', 800, 800)
                            ->label('Foto Penyambut'),
                        Forms\Components\Textarea::make('sambutan_isi')
                            ->label('Isi Sambutan')
                            ->rows(5)
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Profil, Visi, dan Misi Desa')
                    ->schema([
                        Forms\Components\Textarea::make('profil_ringkas')
                            ->label('Gambaran Umum Desa')
                            ->rows(4),
                        Forms\Components\Textarea::make('visi')
                            ->label('Visi Desa')
                            ->rows(3),
                        Forms\Components\Textarea::make('misi')
                            ->label('Misi Desa')
                            ->rows(4)
                            ->helperText('Tulis satu poin misi per baris.'),
                    ]),

                Forms\Components\Section::make('Statistik / Angka Desa')
                    ->description('Data kependudukan tampil di panel Statistik Desa pada Beranda. Total penduduk dihitung otomatis (Laki-laki + Perempuan).')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('jumlah_laki')
                                    ->label('Jumlah Laki-laki')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('Contoh: 4650'),
                                Forms\Components\TextInput::make('jumlah_perempuan')
                                    ->label('Jumlah Perempuan')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('Contoh: 4688'),
                                Forms\Components\TextInput::make('jumlah_kk')
                                    ->label('Jumlah KK (Kepala Keluarga)')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('Contoh: 2840'),
                                Forms\Components\TextInput::make('jumlah_rt')
                                    ->label('Jumlah RT')
                                    ->numeric()
                                    ->integer()
                                    ->minValue(0)
                                    ->nullable()
                                    ->placeholder('Contoh: 24'),
                            ]),
                        Forms\Components\Repeater::make('statistik')
                            ->label('Data Statistik Tambahan (Opsional)')
                            ->schema([
                                Forms\Components\TextInput::make('label')
                                    ->label('Label Data')
                                    ->required()
                                    ->maxLength(100),
                                Forms\Components\TextInput::make('nilai')
                                    ->label('Nilai / Angka')
                                    ->required()
                                    ->maxLength(60),
                                Forms\Components\TextInput::make('satuan')
                                    ->label('Satuan')
                                    ->maxLength(40),
                            ])
                            ->columns(3)
                            ->addActionLabel('Tambah Angka Desa')
                            ->defaultItems(0),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('banner_foto')
                    ->label('Banner')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('nama_desa')
                    ->label('Nama Desa')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp'),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email'),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()->label('Lihat'),
                Tables\Actions\EditAction::make()->label('Ubah'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSettings::route('/'),
            'create' => Pages\CreateSetting::route('/create'),
            'view' => Pages\ViewSetting::route('/{record}'),
            'edit' => Pages\EditSetting::route('/{record}/edit'),
        ];
    }
}
