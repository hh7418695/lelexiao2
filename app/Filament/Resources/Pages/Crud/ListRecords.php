<?php

namespace App\Filament\Resources\Pages\Crud;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords as BaseList;

class ListRecords extends BaseList
{
    protected static string $resource;

    public function mount(): void
    {
        static::$resource = request()->route()->parameter('resourceClass');
    }

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
