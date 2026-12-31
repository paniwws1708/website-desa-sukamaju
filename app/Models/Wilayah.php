<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wilayah extends Model
{
    use HasFactory;

    protected $table = 'wilayahs';

    protected $fillable = [
        'nama',
        'laki_laki',
        'perempuan',
        'jumlah_kk',
        'jumlah_kk_miskin',
        'keterangan',
        'urutan',
    ];

    protected $casts = [
        'laki_laki' => 'integer',
        'perempuan' => 'integer',
        'jumlah_kk' => 'integer',
        'jumlah_kk_miskin' => 'integer',
        'urutan' => 'integer',
    ];

    protected static function booted(): void
    {
        static::addGlobalScope('ordered', function (Builder $builder): void {
            $builder->orderBy('urutan')->orderBy('id');
        });
    }

    public function getTotalAttribute(): int
    {
        return (int) $this->laki_laki + (int) $this->perempuan;
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('urutan')->orderBy('id');
    }
}
