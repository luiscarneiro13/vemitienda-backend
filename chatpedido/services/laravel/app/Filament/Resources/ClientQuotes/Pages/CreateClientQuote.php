<?php

namespace App\Filament\Resources\ClientQuotes\Pages;

use App\Filament\Resources\ClientQuotes\ClientQuoteResource;
use Filament\Resources\Pages\CreateRecord;

class CreateClientQuote extends CreateRecord
{
    protected static string $resource = ClientQuoteResource::class;
}
