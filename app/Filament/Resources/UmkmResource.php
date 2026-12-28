<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UmkmResource\Pages;
use App\Filament\Support\CompressedImageUpload;
use App\Models\Umkm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UmkmResource extends Resource
{
    protected static ?string $model = Umkm::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';

    protected static ?string $navigationGroup = 'Ekonomi & Publikasi';

    protected static ?string $navigationLabel = 'Direktori UMKM';

    protected static ?string $modelLabel = 'UMKM';

    protected static ?string $pluralModelLabel = 'Direktori UMKM';

    protected static ?int $navigationSort = 1;

    public static function shouldRegisterNavigation(): bool
    {
        return (bool) config('desa.fitur_umkm', false);
    }

    public static function canAccess(): bool
    {
        return (bool) config('desa.fitur_umkm', false) && parent::canAccess();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Profil Usaha UMKM')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nama_usaha')
                            ->label('Nama Usaha / Produk')
                            ->required()
                            ->maxLength(200),
                        Forms\Components\TextInput::make('pemilik')
                            ->label('Nama Pemilik')
                            ->required()
                            ->maxLength(150),
                        Forms\Components\TextInput::make('kategori')
                            ->label('Kategori Usaha')
                            ->required()
                            ->maxLength(80)
                            ->datalist([
                                'Kuliner',
                                'Kerajinan',
                                'Pertanian & Peternakan',
                                'Kesehatan & Herbal',
                                'Fesyen & Tekstil',
                                'Jasa',
                                'Lainnya',
                            ]),
                        Forms\Components\TextInput::make('kisaran_harga')
                            ->label('Kisaran Harga')
                            ->required()
                            ->maxLength(100)
                            ->placeholder('Contoh: Rp10.000 - Rp50.000'),
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp Pemilik')
                            ->required()
                            ->maxLength(30)
                            ->regex('/^(?:\+?62|0)8\d{7,12}$/')
                            ->helperText('Contoh: 081234567890 (otomatis menjadi tombol chat WhatsApp).'),
                        Forms\Components\Toggle::make('tampil')
                            ->label('Tampilkan di Website Publik')
                            ->default(true)
                            ->inline(false),
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi Produk / Jasa')
                            ->required()
                            ->rows(4)
                            ->maxLength(2000)
                            ->columnSpanFull(),
                        CompressedImageUpload::make('foto', 'umkm', 1000, 800)
                            ->label('Foto Produk / Tempat Usaha')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('nama_usaha')
                    ->label('Nama Usaha')
                    ->weight('bold')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('pemilik')
                    ->label('Pemilik')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color('info')
                    ->searchable(),
                Tables\Columns\TextColumn::make('kisaran_harga')
                    ->label('Kisaran Harga'),
                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp'),
                Tables\Columns\IconColumn::make('tampil')
                    ->label('Tampil')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('tampil')
                    ->label('Status Tampil')
                    ->trueLabel('Ditampilkan')
                    ->falseLabel('Disembunyikan'),
                Tables\Filters\SelectFilter::make('kategori')
                    ->label('Kategori')
                    ->options(fn (): array => Umkm::query()
                        ->select('kategori')
                        ->distinct()
                        ->orderBy('kategori')
                        ->pluck('kategori', 'kategori')
                        ->all()),
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Ubah'),
                Tables\Actions\DeleteAction::make()->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('Hapus Terpilih'),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUmkms::route('/'),
            'create' => Pages\CreateUmkm::route('/create'),
            'edit' => Pages\EditUmkm::route('/{record}/edit'),
        ];
    }
}
