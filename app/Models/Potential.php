<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\MediaUrlHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Potential extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'foto',
    ];

    protected function mediaAttributes(): array
    {
        return ['foto'];
    }

    public function fotoUrl(): ?string
    {
        return MediaUrlHelper::url($this->foto);
    }
}
