<?php

namespace App\Filament\Widgets;

use App\Models\Gallery;
use App\Models\Official;
use App\Models\Post;
use App\Models\Potential;
use App\Models\Umkm;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DesaOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $stats = [];

        if (config('desa.fitur_umkm', false)) {
            $stats[] = Stat::make('UMKM Ditampilkan', Umkm::query()->visible()->count())
                ->description('Dari total ' . Umkm::query()->count() . ' usaha terdaftar')
                ->icon('heroicon-o-building-storefront')
                ->color('primary');
        }

        $stats[] = Stat::make('Berita Terbit', Post::query()->published()->count())
            ->description('Dari total ' . Post::query()->count() . ' artikel')
            ->icon('heroicon-o-newspaper')
            ->color('info');
        $stats[] = Stat::make('Potensi Desa', Potential::query()->count())
            ->description('Sektor unggulan desa')
            ->icon('heroicon-o-sparkles')
            ->color('success');
        $stats[] = Stat::make('Perangkat & Galeri', Official::query()->count() . ' / ' . Gallery::query()->count())
            ->description('Perangkat desa & foto galeri')
            ->icon('heroicon-o-users')
            ->color('warning');

        return $stats;
    }
}
