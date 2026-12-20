<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\MediaUrlHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Official extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'urutan',
    ];

    protected $casts = [
        'urutan' => 'integer',
    ];

    protected function mediaAttributes(): array
    {
        return ['foto'];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }

    public function fotoUrl(): ?string
    {
        return MediaUrlHelper::url($this->foto);
    }
}
