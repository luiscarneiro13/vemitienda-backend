<?php

namespace App\Filament\Resources\ClientQuotes\Pages;

use App\Domain\Surveys\Models\ClientQuote;
use App\Filament\Resources\ClientQuotes\ClientQuoteResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditClientQuote extends EditRecord
{
    protected static string $resource = ClientQuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('proposal')
                ->label('Ver / Imprimir Informe Técnico PDF')
                ->icon(Heroicon::OutlinedDocumentText)
                ->color('info')
                ->url(fn (ClientQuote $record): string => route('admin.client-quotes.proposal', $record))
                ->openUrlInNewTab(),
            DeleteAction::make(),
        ];
    }
}
