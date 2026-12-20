<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\HtmlSanitizerHelper;
use App\Support\MediaUrlHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'ringkasan',
        'isi',
        'cover',
        'tanggal',
        'tampil',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'tampil' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::saving(function (Post $post) {
            $baseSlug = Str::slug($post->slug ?: $post->judul);
            if ($baseSlug === '') {
                $baseSlug = 'berita-' . Str::random(6);
            }

            if ($post->isDirty('slug') || blank($post->slug)) {
                $slug = $baseSlug;
                $counter = 2;

                while (
                    self::query()
                        ->where('slug', $slug)
                        ->when($post->exists, fn (Builder $q) => $q->whereKeyNot($post->getKey()))
                        ->exists()
                ) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $post->slug = $slug;
            }
        });
    }

    protected function mediaAttributes(): array
    {
        return ['cover'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('tampil', true);
    }

    public function coverUrl(): ?string
    {
        return MediaUrlHelper::url($this->cover);
    }

    public function safeHtmlContent(): string
    {
        return HtmlSanitizerHelper::sanitize($this->isi);
    }
}
