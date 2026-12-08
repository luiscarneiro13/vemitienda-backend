<?php

namespace App\Filament\Resources\ClientSurveys\Pages;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Filament\Resources\ClientSurveys\ClientSurveyResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditClientSurvey extends EditRecord
{
    protected static string $resource = ClientSurveyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('summary')
                ->label('Ver / Imprimir Resumen')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('info')
                ->url(fn (ClientSurvey $record): string => route('admin.client-surveys.summary', $record))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
