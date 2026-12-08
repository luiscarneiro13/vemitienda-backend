<?php

namespace App\Filament\Resources\ClientSurveys\Pages;

use App\Filament\Resources\ClientSurveys\ClientSurveyResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClientSurveys extends ListRecords
{
    protected static string $resource = ClientSurveyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
