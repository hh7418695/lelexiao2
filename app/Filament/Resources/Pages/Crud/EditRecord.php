<?php

namespace App\Filament\Resources\Pages\Crud;

use Filament\Resources\Pages\EditRecord as Base;

class EditRecord extends Base
{
    protected static string $resource;

    public function mount(int|string $record): void
    {
        static::$resource = request()->route()->parameter('resourceClass');
        parent::mount($record);
    }
}
