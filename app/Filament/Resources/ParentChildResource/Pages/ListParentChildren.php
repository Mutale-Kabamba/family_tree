<?php

namespace App\Filament\Resources\ParentChildResource\Pages;

use App\Filament\Resources\ParentChildResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListParentChildren extends ListRecords
{
    protected static string $resource = ParentChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
