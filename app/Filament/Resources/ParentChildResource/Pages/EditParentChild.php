<?php

namespace App\Filament\Resources\ParentChildResource\Pages;

use App\Filament\Resources\ParentChildResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditParentChild extends EditRecord
{
    protected static string $resource = ParentChildResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
