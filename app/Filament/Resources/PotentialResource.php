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
                            ->label('Deskripsi Singkat')
                            ->required()
                            ->rows(4)
                            ->maxLength(3000)
                            ->helperText('Tampil sebagai ringkasan pada kartu di halaman Potensi Desa (dan sebagai isi bila Penjelasan Lengkap dikosongkan).'),
                        CompressedImageUpload::make('foto', 'potentials', 1200, 900)
                            ->label('Foto Utama Potensi Desa'),
                    ]),

                Forms\Components\Section::make('Halaman Detail (Opsional)')
                    ->description('Semua kolom di bawah ini boleh dikosongkan. Jika diisi, akan tampil pada halaman detail saat pengunjung mengklik "Lihat selengkapnya".')
                    ->collapsible()
                    ->schema([
                        Forms\Components\RichEditor::make('isi_lengkap')
                            ->label('Penjelasan Lengkap')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'h2',
                                'h3',
                                'bulletList',
                                'orderedList',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->helperText('Gunakan heading, poin, atau paragraf agar mudah dibaca. Isi disaring otomatis agar aman.'),

                        Forms\Components\Repeater::make('galeri')
                            ->label('Foto Tambahan')
                            ->schema([
                                CompressedImageUpload::make('foto', 'potentials/galeri', 1400, 1050)
                                    ->label('Foto')
                                    ->required(),
                                Forms\Components\TextInput::make('keterangan')
                                    ->label('Keterangan Foto')
                                    ->maxLength(150)
                                    ->placeholder('Keterangan singkat foto (opsional)'),
                            ])
                            ->maxItems(8)
                            ->reorderable()
                            ->defaultItems(0)
                            ->addActionLabel('Tambah Foto')
                            ->itemLabel(fn (array $state): ?string => filled($state['keterangan'] ?? null) ? $state['keterangan'] : 'Foto Tambahan')
                            ->helperText('Maksimal 8 foto. Gunakan foto ukuran wajar (maks 2 MB/foto), otomatis dikompres agar tetap ringan.')
                            ->collapsible(),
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
