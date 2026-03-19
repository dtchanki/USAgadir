<?php

namespace App\Filament\Resources\GDMS\Pages;

use App\Filament\Resources\GDMS\GDMResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGDM extends CreateRecord
{
    protected static string $resource = GDMResource::class;
    protected static bool $canCreateAnother = false;
    protected function getRedirectUrl(): string
{
    return $this->getResource()::getUrl('index');
}
}
