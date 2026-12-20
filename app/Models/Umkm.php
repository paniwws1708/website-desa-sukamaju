<?php

namespace App\Models;

use App\Models\Concerns\DeletesStoredMedia;
use App\Support\MediaUrlHelper;
use App\Support\WhatsAppHelper;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Umkm extends Model
{
    use DeletesStoredMedia;
    use HasFactory;

    protected $table = 'umkm';

    protected $fillable = [
        'nama_usaha',
        'pemilik',
        'kategori',
        'deskripsi',
        'kisaran_harga',
        'whatsapp',
        'foto',
        'tampil',
    ];

    protected $casts = [
        'tampil' => 'boolean',
    ];

    protected function mediaAttributes(): array
    {
        return ['foto'];
    }

    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('tampil', true);
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($term) {
            $like = '%' . addcslashes($term, '%_\\') . '%';
            $subQuery->where('nama_usaha', 'like', $like)
                ->orWhere('pemilik', 'like', $like)
                ->orWhere('kategori', 'like', $like)
                ->orWhere('deskripsi', 'like', $like);
        });
    }

    public function fotoUrl(): ?string
    {
        return MediaUrlHelper::url($this->foto);
    }

    public function whatsappUrl(): ?string
    {
        return WhatsAppHelper::url(
            $this->whatsapp,
            "Halo, saya tertarik dengan produk/jasa dari {$this->nama_usaha}."
        );
    }
}
