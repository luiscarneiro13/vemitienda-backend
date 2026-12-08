<?php

namespace App\Filament\Resources\ClientQuotes;

use App\Domain\Surveys\Models\ClientQuote;
use App\Filament\Resources\ClientQuotes\Pages\CreateClientQuote;
use App\Filament\Resources\ClientQuotes\Pages\EditClientQuote;
use App\Filament\Resources\ClientQuotes\Pages\ListClientQuotes;
use App\Filament\Resources\ClientQuotes\Schemas\ClientQuoteForm;
use App\Filament\Resources\ClientQuotes\Tables\ClientQuotesTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ClientQuoteResource extends Resource
{
    protected static ?string $model = ClientQuote::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    protected static string|UnitEnum|null $navigationGroup = 'Prospección';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Cotizaciones';

    protected static ?string $modelLabel = 'cotización';

    protected static ?string $pluralModelLabel = 'cotizaciones';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ClientQuoteForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClientQuotesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClientQuotes::route('/'),
            'create' => CreateClientQuote::route('/create'),
            'edit' => EditClientQuote::route('/{record}/edit'),
        ];
    }
}
