<?php

namespace App\Filament\Resources\ServiceLevels\Pages;

use App\Filament\Resources\ServiceLevels\ServiceLevelResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListServiceLevels extends ListRecords
{
    protected static string $resource = ServiceLevelResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
