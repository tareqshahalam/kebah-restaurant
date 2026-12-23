<?php

namespace App\Filament\Resources\MarqueeMessageResource\Pages;

use App\Filament\Resources\MarqueeMessageResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMarqueeMessages extends ManageRecords
{
    protected static string $resource = MarqueeMessageResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Add message'),
        ];
    }
}
