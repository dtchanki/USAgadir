<?php

namespace App\Filament\Resources\Finances\Pages;

use App\Filament\Resources\Finances\FinanceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFinance extends CreateRecord
{
    protected static string $resource = FinanceResource::class;
    protected static bool $canCreateAnother = false;
    protected function getRedirectUrl(): string
{
    return $this->getResource()::getUrl('index');
}
}
