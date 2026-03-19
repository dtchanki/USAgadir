<?php

namespace App\Filament\Resources\GDMS\Pages;

use App\Filament\Resources\GDMS\GDMResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditGDM extends EditRecord
{
    protected static string $resource = GDMResource::class;
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),

        ];
    }
}
