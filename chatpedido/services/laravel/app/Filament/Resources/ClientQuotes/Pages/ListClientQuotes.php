<?php

namespace App\Filament\Resources\ClientQuotes\Pages;

use App\Filament\Resources\ClientQuotes\ClientQuoteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListClientQuotes extends ListRecords
{
    protected static string $resource = ClientQuoteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
