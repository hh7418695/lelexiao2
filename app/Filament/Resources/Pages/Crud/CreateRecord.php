<?php

namespace App\Filament\Resources\Pages\Crud;

use Filament\Resources\Pages\CreateRecord as Base;

class CreateRecord extends Base
{
    protected static string $resource;

    public function mount(): void
    {
        static::$resource = request()->route()->parameter('resourceClass');
    }
}
