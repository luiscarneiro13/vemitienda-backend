<?php

namespace App\Filament\Resources\ProspectClients;

use App\Domain\Surveys\Models\ProspectClient;
use App\Filament\Resources\ProspectClients\Pages\CreateProspectClient;
use App\Filament\Resources\ProspectClients\Pages\EditProspectClient;
use App\Filament\Resources\ProspectClients\Pages\ListProspectClients;
use App\Filament\Resources\ProspectClients\Schemas\ProspectClientForm;
use App\Filament\Resources\ProspectClients\Tables\ProspectClientsTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ProspectClientResource extends Resource
{
    protected static ?string $model = ProspectClient::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserPlus;

    protected static string|UnitEnum|null $navigationGroup = 'Prospección';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Clientes Prospectos';

    protected static ?string $modelLabel = 'cliente prospecto';

    protected static ?string $pluralModelLabel = 'clientes prospectos';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ProspectClientForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProspectClientsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProspectClients::route('/'),
            'create' => CreateProspectClient::route('/create'),
            'edit' => EditProspectClient::route('/{record}/edit'),
        ];
    }
}
