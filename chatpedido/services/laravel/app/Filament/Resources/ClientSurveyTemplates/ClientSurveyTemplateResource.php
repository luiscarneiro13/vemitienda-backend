<?php

namespace App\Filament\Resources\ClientSurveyTemplates;

use App\Domain\Surveys\Models\ClientSurveyTemplate;
use App\Filament\Resources\ClientSurveyTemplates\Pages\CreateClientSurveyTemplate;
use App\Filament\Resources\ClientSurveyTemplates\Pages\EditClientSurveyTemplate;
use App\Filament\Resources\ClientSurveyTemplates\Pages\ListClientSurveyTemplates;
use App\Filament\Resources\ClientSurveyTemplates\Schemas\ClientSurveyTemplateForm;
use App\Filament\Resources\ClientSurveyTemplates\Tables\ClientSurveyTemplatesTable;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class ClientSurveyTemplateResource extends Resource
{
    protected static ?string $model = ClientSurveyTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentDuplicate;

    protected static string|UnitEnum|null $navigationGroup = 'Prospección';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Plantillas de Encuesta';

    protected static ?string $modelLabel = 'plantilla de encuesta';

    protected static ?string $pluralModelLabel = 'plantillas de encuesta';

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole('super_admin') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return ClientSurveyTemplateForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ClientSurveyTemplatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListClientSurveyTemplates::route('/'),
            'create' => CreateClientSurveyTemplate::route('/create'),
            'edit' => EditClientSurveyTemplate::route('/{record}/edit'),
        ];
    }
}
