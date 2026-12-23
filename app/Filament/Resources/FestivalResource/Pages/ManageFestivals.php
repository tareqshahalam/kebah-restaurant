<?php

namespace App\Filament\Resources\FestivalResource\Pages;

use App\Filament\Resources\FestivalResource;
use App\Models\Festival;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageFestivals extends ManageRecords
{
    protected static string $resource = FestivalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Add offer / wish')
                ->after(fn (Festival $record) => $record->syncDiscounts()),
        ];
    }
}
