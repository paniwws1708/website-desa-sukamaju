<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Filament\Support\CompressedImageUpload;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?string $navigationGroup = 'Ekonomi & Publikasi';

    protected static ?string $navigationLabel = 'Galeri Foto';

    protected static ?string $modelLabel = 'Foto Galeri';

    protected static ?string $pluralModelLabel = 'Galeri Foto';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Unggah Foto Dokumentasi Desa')
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Foto')
                            ->required()
                            ->maxLength(200),
                        CompressedImageUpload::make('file', 'galleries', 1400, 1050)
                            ->label('Berkas Foto')
                            ->required(),
                        Forms\Components\Textarea::make('caption')
                            ->label('Keterangan (Caption)')
                            ->rows(3)
                            ->maxLength(500),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('file')
                    ->label('Foto')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->weight('bold')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('caption')
                    ->label('Keterangan')
                    ->limit(65)
                    ->wrap(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Diunggah')
                    ->date('d M Y')
                    ->sortable(),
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
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
