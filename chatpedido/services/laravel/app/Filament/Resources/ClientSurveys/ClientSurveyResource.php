<?php

namespace App\Filament\Resources\ClientSurveys;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Filament\Resources\ClientSurveys\Pages\CreateClientSurvey;
use App\Filament\Resources\ClientSurveys\Pages\EditClientSurvey;
use App\Filament\Resources\ClientSurveys\Pages\ListClientSurveys;
use App\Filament\Resources\ClientSurveys\Schemas\ClientSurveyForm;
use App\Filament\Resources\ClientSurveys\Tables\ClientSurveysTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ClientSurveyResource extends Resource
{
    protected static ?string $model = ClientSurvey::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Prospección';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Encuestas de Clientes';

    protected static ?string $modelLabel = 'encuesta';

    protected static ?string $pluralModelLabel = 'encuestas de clientes';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ClientSurveyForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClientSurveysTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClientSurveys::route('/'),
            'create' => CreateClientSurvey::route('/create'),
            'edit' => EditClientSurvey::route('/{record}/edit'),
        ];
    }
}
