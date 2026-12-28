<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OfficialResource\Pages;
use App\Filament\Support\CompressedImageUpload;
use App\Models\Official;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OfficialResource extends Resource
{
    protected static ?string $model = Official::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Informasi Desa';

    protected static ?string $navigationLabel = 'Pemerintah Desa';

    protected static ?string $modelLabel = 'Perangkat Desa';

    protected static ?string $pluralModelLabel = 'Pemerintah Desa';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Perangkat Desa')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Lengkap & Gelar')
                            ->required()
                            ->maxLength(150),
                        Forms\Components\TextInput::make('jabatan')
                            ->label('Jabatan')
                            ->required()
                            ->maxLength(150),
                        Forms\Components\Select::make('parent_id')
                            ->label('Atasan')
                            ->relationship(
                                name: 'parent',
                                titleAttribute: 'nama',
                                modifyQueryUsing: fn ($query, ?Official $record) => $query
                                    ->when($record?->exists, fn ($q) => $q->whereKeyNot($record->getKey()))
                                    ->orderBy('urutan')
                                    ->orderBy('id')
                            )
                            ->getOptionLabelFromRecordUsing(fn (Official $record): string => "{$record->nama} — {$record->jabatan}")
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->placeholder('Tidak ada (Puncak / Kepala Desa)')
                            ->helperText('Pilih atasan langsung untuk membentuk bagan struktur organisasi.'),
                        Forms\Components\TextInput::make('urutan')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->helperText('Angka lebih kecil tampil lebih dahulu.'),
                        CompressedImageUpload::make('foto', 'officials', 800, 800)
                            ->label('Foto Perangkat')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Informasi Lanjutan (Ditampilkan di Popup)')
                    ->description('Semua kolom di bawah ini boleh dikosongkan. Jika diisi, informasi akan tampil pada popup saat kartu perangkat desa diklik. Kolom kontak publik hanya diisi bila memang boleh dipublikasikan (misalnya email atau nomor kantor desa), bukan nomor pribadi.')
                    ->columns(2)
                    ->collapsible()
                    ->schema([
                        Forms\Components\TextInput::make('masa_jabatan')
                            ->label('Masa Jabatan')
                            ->maxLength(100)
                            ->placeholder('Contoh: 2022 - 2028'),
                        Forms\Components\TextInput::make('pendidikan')
                            ->label('Pendidikan')
                            ->maxLength(150)
                            ->placeholder('Contoh: S1 Ilmu Pemerintahan'),
                        Forms\Components\TextInput::make('kontak_publik')
                            ->label('Kontak Publik')
                            ->maxLength(150)
                            ->placeholder('Contoh: pemdes@sukamaju.desa.id atau (0265) 123456')
                            ->helperText('Hanya isi kontak kantor/publik yang boleh dilihat umum, BUKAN nomor pribadi.')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('profil_singkat')
                            ->label('Profil / Sambutan Singkat')
                            ->rows(3)
                            ->maxLength(2000)
                            ->placeholder('Tuliskan profil atau pesan singkat pejabat...')
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('tugas_fungsi')
                            ->label('Tugas Pokok dan Fungsi')
                            ->rows(5)
                            ->maxLength(4000)
                            ->placeholder("Tulis satu poin tugas per baris.\nContoh:\nMemimpin penyelenggaraan pemerintahan desa.\nMembina kehidupan masyarakat desa.")
                            ->helperText('Tulis satu poin per baris. Di halaman publik akan ditampilkan sebagai daftar berbutir.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('urutan', 'asc')
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jabatan')
                    ->label('Jabatan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('parent.nama')
                    ->label('Atasan')
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('urutan')
                    ->label('Urutan')
                    ->sortable()
                    ->badge(),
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
            'index' => Pages\ListOfficials::route('/'),
            'create' => Pages\CreateOfficial::route('/create'),
            'edit' => Pages\EditOfficial::route('/{record}/edit'),
        ];
    }
}
