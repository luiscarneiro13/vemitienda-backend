<?php

namespace App\Filament\Resources\ClientSurveyTemplates\Pages;

use App\Filament\Resources\ClientSurveyTemplates\ClientSurveyTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditClientSurveyTemplate extends EditRecord
{
    protected static string $resource = ClientSurveyTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
