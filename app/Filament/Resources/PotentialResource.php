<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PotentialResource\Pages;
use App\Filament\Support\CompressedImageUpload;
use App\Models\Potential;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PotentialResource extends Resource
{
    protected static ?string $model = Potential::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Informasi Desa';

    protected static ?string $navigationLabel = 'Potensi Desa';

    protected static ?string $modelLabel = 'Potensi Desa';

    protected static ?string $pluralModelLabel = 'Potensi Desa';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Potensi Desa')
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Potensi')
                            ->required()
                            ->maxLength(200),
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi Potensi')
                            ->required()
                            ->rows(5)
                            ->maxLength(3000),
                        CompressedImageUpload::make('foto', 'potentials', 1200, 900)
                            ->label('Foto Potensi Desa'),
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
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->weight('bold')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(70)
                    ->wrap(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Diperbarui')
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
            'index' => Pages\ListPotentials::route('/'),
            'create' => Pages\CreatePotential::route('/create'),
            'edit' => Pages\EditPotential::route('/{record}/edit'),
        ];
    }
}
