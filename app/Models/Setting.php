<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\MediaUrlHelper;
use App\Support\WhatsAppHelper;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class Setting extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    public const CACHE_KEY = 'desa_settings_current';

    protected $fillable = [
        'nama_desa',
        'tagline',
        'logo_desa',
        'alamat',
        'jam_layanan',
        'whatsapp',
        'email',
        'link_peta',
        'peta_embed_url',
        'facebook_url',
        'instagram_url',
        'statistik',
        'jumlah_laki',
        'jumlah_perempuan',
        'jumlah_kk',
        'jumlah_rt',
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
        'jumlah_laki' => 'integer',
        'jumlah_perempuan' => 'integer',
        'jumlah_kk' => 'integer',
        'jumlah_rt' => 'integer',
    ];

    protected static function booted(): void
    {
        $clearCache = static fn () => Cache::forget(self::CACHE_KEY);

        static::saved($clearCache);
        static::deleted($clearCache);
    }

    protected function mediaAttributes(): array
    {
        return ['banner_foto', 'sambutan_foto', 'logo_desa'];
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

    public static function logoUrl(?self $setting = null): string
    {
        $instance = $setting ?? self::current();
        $logo = $instance?->logo_desa;

        if (filled($logo)) {
            if (str_starts_with($logo, 'http://') || str_starts_with($logo, 'https://') || str_starts_with($logo, '/')) {
                return $logo;
            }

            if (Storage::disk('public')->exists($logo)) {
                return MediaUrlHelper::url($logo);
            }
        }

        if (is_file(public_path('images/logo-desa.png'))) {
            return asset('images/logo-desa.png');
        }

        return asset('images/logo-sementara.svg');
    }

    public function safeMapUrl(): ?string
    {
        return MediaUrlHelper::safeExternalUrl($this->link_peta);
    }

    public function safeEmbedMapUrl(): ?string
    {
        $url = MediaUrlHelper::safeExternalUrl($this->peta_embed_url);
        if ($url === null) {
            return null;
        }

        if (
            str_starts_with($url, 'https://www.google.com/maps/') ||
            str_starts_with($url, 'https://maps.google.com/')
        ) {
            return $url;
        }

        return null;
    }

    public function safeFacebookUrl(): ?string
    {
        return MediaUrlHelper::safeExternalUrl($this->facebook_url);
    }

    public function safeInstagramUrl(): ?string
    {
        return MediaUrlHelper::safeExternalUrl($this->instagram_url);
    }

    public function whatsappUrl(?string $message = null): ?string
    {
        return WhatsAppHelper::url($this->whatsapp, $message);
    }

    public function totalPenduduk(): int
    {
        return (int) ($this->jumlah_laki ?? 0) + (int) ($this->jumlah_perempuan ?? 0);
    }

    public function hasStatistikKependudukan(): bool
    {
        return $this->jumlah_laki !== null
            || $this->jumlah_perempuan !== null
            || $this->jumlah_kk !== null
            || $this->jumlah_rt !== null;
    }
}
