<?php

namespace App\Filament\Resources\SettingResource\Pages;

use App\Filament\Resources\SettingResource;
use App\Models\Setting;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSettings extends ListRecords
{
    protected static string $resource = SettingResource::class;

    public function mount(): void
    {
        parent::mount();

        $setting = Setting::query()->first();

        if ($setting !== null) {
            $user = auth()->user();

            if ($user?->can('update', $setting)) {
                $this->redirect(SettingResource::getUrl('edit', ['record' => $setting]));

                return;
            }

            if ($user?->can('view', $setting)) {
                $this->redirect(SettingResource::getUrl('view', ['record' => $setting]));
            }
        }
    }

    protected function getHeaderActions(): array
    {
        if (! SettingResource::canCreate()) {
            return [];
        }

        return [
            Actions\CreateAction::make()->label('Buat Pengaturan'),
        ];
    }
}
