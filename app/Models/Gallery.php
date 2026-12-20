<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\MediaUrlHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    protected $fillable = [
        'judul',
        'file',
        'caption',
    ];

    protected function mediaAttributes(): array
    {
        return ['file'];
    }

    public function fileUrl(): ?string
    {
        return MediaUrlHelper::url($this->file);
    }
}
