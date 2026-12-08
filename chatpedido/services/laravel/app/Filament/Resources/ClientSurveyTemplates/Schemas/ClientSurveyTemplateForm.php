<?php

namespace App\Filament\Resources\ClientSurveyTemplates\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ClientSurveyTemplateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos de la Plantilla')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, Set $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        TextInput::make('industry')
                            ->label('Rubro / Industria')
                            ->required()
                            ->maxLength(100),
                        Toggle::make('is_active')
                            ->label('Activa')
                            ->default(true),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Section::make('Esquema JSON de Preguntas')
                    ->description('Estructura JSON con clave "sections" y sus campos dinámicos.')
                    ->columnSpanFull()
                    ->schema([
                        Textarea::make('schema')
                            ->label('Schema JSON')
                            ->required()
                            ->rule('json')
                            ->rows(28)
                            ->extraInputAttributes([
                                'class' => 'font-mono text-xs',
                                'spellcheck' => 'false',
                            ])
                            ->formatStateUsing(function (mixed $state): string {
                                if (is_array($state)) {
                                    return (string) json_encode(
                                        $state,
                                        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
                                    );
                                }

                                return is_string($state) ? $state : "{\n    \"sections\": []\n}";
                            })
                            ->dehydrateStateUsing(function (mixed $state): array {
                                if (is_array($state)) {
                                    return $state;
                                }

                                $decoded = json_decode((string) $state, true);

                                return is_array($decoded) ? $decoded : [];
                            })
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
