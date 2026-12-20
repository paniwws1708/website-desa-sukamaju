<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

trait DeletesStoredMedia
{
    protected static function bootDeletesStoredMedia(): void
    {
        static::updating(function (Model $model) {
            foreach ($model->mediaAttributes() as $attribute) {
                if ($model->isDirty($attribute)) {
                    $original = $model->getOriginal($attribute);
                    self::deleteStoredMediaPath($original);
                }
            }
        });

        static::deleted(function (Model $model) {
            foreach ($model->mediaAttributes() as $attribute) {
                self::deleteStoredMediaPath($model->getAttribute($attribute));
            }
        });
    }

    /**
     * @return array<int, string>
     */
    abstract protected function mediaAttributes(): array;

    private static function deleteStoredMediaPath(?string $path): void
    {
        if (blank($path)) {
            return;
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        $disk = Storage::disk('public');
        if ($disk->exists($path)) {
            $disk->delete($path);
        }
    }
}
