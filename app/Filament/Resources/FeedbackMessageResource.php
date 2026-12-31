<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FeedbackMessageResource\Pages;
use App\Models\FeedbackMessage;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FeedbackMessageResource extends Resource
{
    protected static ?string $model = FeedbackMessage::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static ?string $navigationGroup = 'Informasi Desa';

    protected static ?string $navigationLabel = 'Kritik & Saran';

    protected static ?string $modelLabel = 'Kritik & Saran';

    protected static ?string $pluralModelLabel = 'Kritik & Saran';

    protected static ?int $navigationSort = 5;

    public static function getNavigationBadge(): ?string
    {
        $unread = static::getModel()::query()->where('sudah_dibaca', false)->count();

        return $unread > 0 ? (string) $unread : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Infolists\Components\TextEntry::make('created_at')
                    ->label('Tanggal Kirim')
                    ->dateTime('d M Y, H:i'),
                Infolists\Components\TextEntry::make('nama')
                    ->label('Nama Pengirim'),
                Infolists\Components\TextEntry::make('email')
                    ->label('Email')
                    ->placeholder('—'),
                Infolists\Components\TextEntry::make('telepon')
                    ->label('No. Telepon')
                    ->placeholder('—'),
                Infolists\Components\IconEntry::make('sudah_dibaca')
                    ->label('Sudah Dibaca')
                    ->boolean(),
                Infolists\Components\TextEntry::make('pesan')
                    ->label('Isi Pesan')
                    ->columnSpanFull(),
            ])
            ->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('telepon')
                    ->label('Telepon')
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('pesan')
                    ->label('Cuplikan Pesan')
                    ->limit(60)
                    ->wrap(),
                Tables\Columns\IconColumn::make('sudah_dibaca')
                    ->label('Dibaca')
                    ->boolean()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-envelope')
                    ->trueColor('success')
                    ->falseColor('warning'),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('sudah_dibaca')
                    ->label('Status Baca')
                    ->trueLabel('Sudah dibaca')
                    ->falseLabel('Belum dibaca'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Lihat')
                    ->modalHeading('Detail Kritik & Saran'),
                Tables\Actions\Action::make('tandai_dibaca')
                    ->label('Tandai Dibaca')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (FeedbackMessage $record): bool => ! $record->sudah_dibaca)
                    ->action(fn (FeedbackMessage $record): bool => $record->update(['sudah_dibaca' => true])),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus'),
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
            'index' => Pages\ListFeedbackMessages::route('/'),
        ];
    }
}
