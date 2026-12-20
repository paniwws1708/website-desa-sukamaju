<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class PanduanPengelolaWidget extends Widget
{
    protected static string $view = 'filament.widgets.panduan-pengelola-widget';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';
}
