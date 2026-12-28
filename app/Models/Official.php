<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\MediaUrlHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Official extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'nama',
        'jabatan',
        'foto',
        'urutan',
        'tugas_fungsi',
        'profil_singkat',
        'masa_jabatan',
        'pendidikan',
        'kontak_publik',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'urutan' => 'integer',
    ];

    protected function mediaAttributes(): array
    {
        return ['foto'];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id')->ordered();
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function fotoUrl(): ?string
    {
        return MediaUrlHelper::url($this->foto);
    }

    /**
     * @return array<int, string>
     */
    public function tugasFungsiList(): array
    {
        if (blank($this->tugas_fungsi)) {
            return [];
        }

        $lines = preg_split('/\r\n|\r|\n/', (string) $this->tugas_fungsi) ?: [];

        return array_values(array_filter(array_map('trim', $lines), static fn (string $line): bool => $line !== ''));
    }

    /**
     * @return array<string, mixed>
     */
    public function toPopupPayload(string $namaDesa): array
    {
        return [
            'id' => $this->id,
            'nama' => (string) $this->nama,
            'jabatan' => (string) $this->jabatan,
            'foto' => $this->fotoUrl(),
            'nama_desa' => $namaDesa,
            'masa_jabatan' => filled($this->masa_jabatan) ? (string) $this->masa_jabatan : null,
            'pendidikan' => filled($this->pendidikan) ? (string) $this->pendidikan : null,
            'profil_singkat' => filled($this->profil_singkat) ? (string) $this->profil_singkat : null,
            'tugas_fungsi' => $this->tugasFungsiList(),
            'kontak_publik' => filled($this->kontak_publik) ? (string) $this->kontak_publik : null,
        ];
    }
}
