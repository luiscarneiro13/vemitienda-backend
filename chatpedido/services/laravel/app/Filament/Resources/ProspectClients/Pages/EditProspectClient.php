<?php

namespace App\Filament\Resources\ProspectClients\Pages;

use App\Filament\Resources\ProspectClients\ProspectClientResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProspectClient extends EditRecord
{
    protected static string $resource = ProspectClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
