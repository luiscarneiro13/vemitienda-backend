<?php

namespace App\Filament\Resources\ClientSurveyTemplates\Pages;

use App\Filament\Resources\ClientSurveyTemplates\ClientSurveyTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClientSurveyTemplates extends ListRecords
{
    protected static string $resource = ClientSurveyTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
