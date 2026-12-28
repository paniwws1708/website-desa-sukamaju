<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\HtmlSanitizerHelper;
use App\Support\MediaUrlHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Potential extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'deskripsi',
        'isi_lengkap',
        'foto',
        'galeri',
    ];

    protected $casts = [
        'galeri' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Potential $potential): void {
            // Slug lama tidak berubah saat judul diedit, kecuali slug masih kosong atau diubah langsung.
            if (filled($potential->slug) && ! $potential->isDirty('slug')) {
                return;
            }

            $base = Str::slug((string) ($potential->slug ?: $potential->judul));
            if ($base === '') {
                $base = 'potensi-' . Str::random(6);
            }

            $slug = $base;
            $counter = 2;

            while (
                self::query()
                    ->where('slug', $slug)
                    ->when($potential->exists, fn (Builder $q) => $q->whereKeyNot($potential->getKey()))
                    ->exists()
            ) {
                $slug = $base . '-' . $counter;
                $counter++;
            }

            $potential->slug = $slug;
        });
    }

    protected function mediaAttributes(): array
    {
        return ['foto'];
    }

    public function fotoUrl(): ?string
    {
        return MediaUrlHelper::url($this->foto);
    }

    public function safeHtmlContent(): string
    {
        return HtmlSanitizerHelper::sanitize($this->isi_lengkap);
    }

    /**
     * @return array<int, array{url: string, caption: string}>
     */
    public function galeriItems(): array
    {
        if (! is_array($this->galeri)) {
            return [];
        }

        $items = [];
        foreach ($this->galeri as $entry) {
            if (! is_array($entry)) {
                continue;
            }

            $path = $entry['foto'] ?? null;
            $url = MediaUrlHelper::url(is_string($path) ? $path : null);
            if ($url === null) {
                continue;
            }

            $items[] = [
                'url' => $url,
                'caption' => trim((string) ($entry['keterangan'] ?? '')),
            ];
        }

        return $items;
    }
}
