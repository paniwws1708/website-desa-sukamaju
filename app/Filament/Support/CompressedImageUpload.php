<?php

namespace App\Filament\Support;

use App\Services\ImageCompressionService;
use Filament\Forms\Components\FileUpload;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class CompressedImageUpload
{
    public static function make(
        string $name,
        string $directory,
        int $maxWidth = 1400,
        int $maxHeight = 1400,
        int $quality = 80
    ): FileUpload {
        return FileUpload::make($name)
            ->disk('public')
            ->directory($directory)
            ->visibility('public')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->maxSize(ImageCompressionService::MAX_SIZE_KB)
            ->rules(['mimes:jpg,jpeg,png,webp', 'max:' . ImageCompressionService::MAX_SIZE_KB])
            ->imagePreviewHeight('180')
            ->helperText('Format JPG, PNG, atau WebP. Maksimal 2 MB. Foto dikompres otomatis agar ringan.')
            ->saveUploadedFileUsing(
                static fn (TemporaryUploadedFile $file): string => app(ImageCompressionService::class)->storeCompressed(
                    $file,
                    $directory,
                    $maxWidth,
                    $maxHeight,
                    $quality
                )
            );
    }
}
