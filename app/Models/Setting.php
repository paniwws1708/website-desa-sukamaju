<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\MediaUrlHelper;
use App\Support\WhatsAppHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class Setting extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    public const CACHE_KEY = 'desa_settings_current';

    protected $fillable = [
        'nama_desa',
        'tagline',
        'alamat',
        'jam_layanan',
        'whatsapp',
        'email',
        'link_peta',
        'statistik',
        'banner_foto',
        'sambutan_judul',
        'sambutan_isi',
        'sambutan_nama',
        'sambutan_jabatan',
        'sambutan_foto',
        'profil_ringkas',
        'visi',
        'misi',
    ];

    protected $casts = [
        'statistik' => 'array',
    ];

    protected static function booted(): void
    {
        $clearCache = static fn () => Cache::forget(self::CACHE_KEY);

        static::saved($clearCache);
        static::deleted($clearCache);
    }

    protected function mediaAttributes(): array
    {
        return ['banner_foto', 'sambutan_foto'];
    }

    public static function current(): ?self
    {
        return Cache::remember(self::CACHE_KEY, now()->addMinutes(10), function () {
            return self::query()->first();
        });
    }

    public function bannerUrl(): ?string
    {
        return MediaUrlHelper::url($this->banner_foto);
    }

    public function sambutanFotoUrl(): ?string
    {
        return MediaUrlHelper::url($this->sambutan_foto);
    }

    public function safeMapUrl(): ?string
    {
        return MediaUrlHelper::safeExternalUrl($this->link_peta);
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        return WhatsAppHelper::url($this->whatsapp, $message);
    }
}
