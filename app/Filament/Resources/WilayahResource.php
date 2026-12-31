<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WilayahResource\Pages;
use App\Models\Wilayah;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WilayahResource extends Resource
{
    protected static ?string $model = Wilayah::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationGroup = 'Informasi Desa';

    protected static ?string $navigationLabel = 'Wilayah Desa';

    protected static ?string $modelLabel = 'Wilayah Desa';

    protected static ?string $pluralModelLabel = 'Wilayah Desa';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Wilayah / Dusun / RW')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Wilayah')
                            ->required()
                            ->maxLength(150)
                            ->helperText('Contoh: Dusun I atau RW 01')
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('laki_laki')
                            ->label('Jumlah Laki-laki')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Forms\Components\TextInput::make('perempuan')
                            ->label('Jumlah Perempuan')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Forms\Components\TextInput::make('jumlah_kk')
                            ->label('Jumlah KK')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
                        Forms\Components\TextInput::make('jumlah_kk_miskin')
                            ->label('Jumlah KK Miskin')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->lte('jumlah_kk')
                            ->validationMessages([
                                'lte' => 'Jumlah KK miskin tidak boleh lebih besar dari jumlah KK.',
                            ]),
                        Forms\Components\TextInput::make('urutan')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->helperText('Angka lebih kecil tampil lebih dahulu.'),
                        Forms\Components\Textarea::make('keterangan')
                            ->label('Keterangan (Opsional)')
                            ->rows(3)
                            ->maxLength(500)
                            ->placeholder('Penjelasan singkat mengenai wilayah ini (opsional).')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan', 'asc')
            ->reorderable('urutan')
            ->columns([
                Tables\Columns\TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->badge(),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Wilayah')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('laki_laki')
                    ->label('Laki-laki')
                    ->numeric(thousandsSeparator: '.')
                    ->sortable()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('perempuan')
                    ->label('Perempuan')
                    ->numeric(thousandsSeparator: '.')
                    ->sortable()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('total')
                    ->label('Total')
                    ->state(fn (Wilayah $record): int => $record->total)
                    ->numeric(thousandsSeparator: '.')
                    ->weight('bold')
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('jumlah_kk')
                    ->label('KK')
                    ->numeric(thousandsSeparator: '.')
                    ->sortable()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('jumlah_kk_miskin')
                    ->label('KK Miskin')
                    ->numeric(thousandsSeparator: '.')
                    ->sortable()
                    ->alignCenter(),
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
            'index' => Pages\ListWilayahs::route('/'),
            'create' => Pages\CreateWilayah::route('/create'),
            'edit' => Pages\EditWilayah::route('/{record}/edit'),
        ];
    }
}
