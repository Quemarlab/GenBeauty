<?php

namespace App\Filament\Resources\ServiceLevels\Pages;

use App\Filament\Resources\ServiceLevels\ServiceLevelResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditServiceLevel extends EditRecord
{
    protected static string $resource = ServiceLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
