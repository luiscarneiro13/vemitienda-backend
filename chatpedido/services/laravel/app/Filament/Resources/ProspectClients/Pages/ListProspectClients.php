<?php

namespace App\Filament\Resources\ProspectClients\Pages;

use App\Filament\Resources\ProspectClients\ProspectClientResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProspectClients extends ListRecords
{
    protected static string $resource = ProspectClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
