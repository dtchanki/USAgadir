<?php

namespace App\Filament\Resources\GDMS\Pages;

use App\Filament\Resources\GDMS\GDMResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListGDMS extends ListRecords
{
    protected static string $resource = GDMResource::class;
    protected static ?string $title = 'All Home Groups';

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
