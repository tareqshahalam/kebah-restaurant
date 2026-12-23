<?php

namespace App\Filament\Resources\OnlineServiceResource\Pages;

use App\Filament\Resources\OnlineServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageOnlineServices extends ManageRecords
{
    protected static string $resource = OnlineServiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Add service'),
        ];
    }
}
