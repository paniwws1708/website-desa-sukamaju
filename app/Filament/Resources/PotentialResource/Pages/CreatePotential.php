<?php

namespace App\Filament\Resources\PotentialResource\Pages;

use App\Filament\Resources\PotentialResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePotential extends CreateRecord
{
    protected static string $resource = PotentialResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
