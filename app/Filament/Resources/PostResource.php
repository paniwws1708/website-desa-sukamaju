<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Filament\Support\CompressedImageUpload;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'Ekonomi & Publikasi';

    protected static ?string $navigationLabel = 'Berita & Kegiatan';

    protected static ?string $modelLabel = 'Berita & Kegiatan';

    protected static ?string $pluralModelLabel = 'Berita & Kegiatan';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Berita / Kegiatan Desa')
                    ->columns(2)
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Berita / Kegiatan')
                            ->required()
                            ->maxLength(200)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (string $operation, ?string $state, Set $set): void {
                                if ($operation === 'create' && filled($state)) {
                                    $set('slug', Str::slug($state));
                                }
                            }),
                        Forms\Components\TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->maxLength(220)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Otomatis dibuat dari judul, dapat disesuaikan (huruf kecil dan tanda hubung).'),
                        Forms\Components\DatePicker::make('tanggal')
                            ->label('Tanggal Kegiatan / Terbit')
                            ->required()
                            ->default(now()),
                        Forms\Components\Toggle::make('tampil')
                            ->label('Tampilkan di Website Publik')
                            ->default(true)
                            ->inline(false),
                        Forms\Components\Textarea::make('ringkasan')
                            ->label('Ringkasan Singkat')
                            ->required()
                            ->rows(3)
                            ->maxLength(500)
                            ->columnSpanFull(),
                        Forms\Components\RichEditor::make('isi')
                            ->label('Isi Lengkap Berita')
                            ->required()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'h2',
                                'h3',
                                'bulletList',
                                'orderedList',
                                'blockquote',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->columnSpanFull(),
                        CompressedImageUpload::make('cover', 'posts', 1400, 900)
                            ->label('Foto Sampul (Cover)')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('tanggal', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('cover')
                    ->label('Sampul')
                    ->disk('public'),
                Tables\Columns\TextColumn::make('judul')
                    ->label('Judul')
                    ->weight('bold')
                    ->limit(55)
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('tanggal')
                    ->label('Tanggal')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\IconColumn::make('tampil')
                    ->label('Tampil')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('tampil')
                    ->label('Status Publikasi')
                    ->trueLabel('Diterbitkan')
                    ->falseLabel('Draf / Disembunyikan'),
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
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}
