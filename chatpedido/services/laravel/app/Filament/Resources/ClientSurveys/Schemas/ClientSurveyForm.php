<?php

namespace App\Filament\Resources\ClientSurveys\Schemas;

use App\Domain\Surveys\Models\ClientSurvey;
use App\Domain\Surveys\Models\ClientSurveyTemplate;
use App\Domain\Surveys\Models\ProspectClient;
use App\Domain\Surveys\Services\SurveySchemaBuilder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ClientSurveyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make(function (Get $get): array {
                    $templateId = $get('template_id');

                    $template = $templateId
                        ? ClientSurveyTemplate::find($templateId)
                        : ClientSurveyTemplate::where('slug', 'gimnasio-general')->first();

                    return [
                        Step::make('Cliente')
                            ->icon(Heroicon::OutlinedUserCircle)
                            ->schema([
                                Section::make('Datos de la Encuesta')
                                    ->description('Selecciona o crea el cliente prospecto y define el título.')
                                    ->columns(['default' => 1, 'md' => 2])
                                    ->schema([
                                        Select::make('prospect_client_id')
                                            ->label('Cliente Prospecto')
                                            ->relationship('prospectClient', 'name')
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live()
                                            ->afterStateUpdated(function (int|string|null $state, Get $get, Set $set): void {
                                                if (blank($state) || filled($get('title'))) {
                                                    return;
                                                }

                                                $clientName = ProspectClient::find($state)?->name;

                                                if (filled($clientName)) {
                                                    $set('title', 'Levantamiento — ' . $clientName);
                                                }
                                            })
                                            ->createOptionForm([
                                                Grid::make(['default' => 1, 'md' => 2])
                                                    ->schema([
                                                        TextInput::make('name')
                                                            ->label('Nombre del negocio / gimnasio')
                                                            ->required()
                                                            ->maxLength(255),
                                                        TextInput::make('contact_name')
                                                            ->label('Persona de contacto')
                                                            ->maxLength(255),
                                                        TextInput::make('phone')
                                                            ->label('WhatsApp / Teléfono')
                                                            ->tel()
                                                            ->maxLength(50),
                                                        TextInput::make('email')
                                                            ->label('Correo electrónico')
                                                            ->email()
                                                            ->maxLength(255),
                                                        TextInput::make('city')
                                                            ->label('Ciudad')
                                                            ->maxLength(120),
                                                        TextInput::make('industry')
                                                            ->label('Rubro / Industria')
                                                            ->default('gimnasio')
                                                            ->maxLength(100),
                                                        Textarea::make('notes')
                                                            ->label('Notas del cliente')
                                                            ->rows(2)
                                                            ->autosize()
                                                            ->columnSpanFull(),
                                                    ]),
                                            ])
                                            ->createOptionUsing(function (array $data): int {
                                                $data['created_by'] = auth()->id();

                                                return ProspectClient::create($data)->getKey();
                                            }),

                                        Select::make('template_id')
                                            ->label('Plantilla de Encuesta')
                                            ->relationship('template', 'name')
                                            ->default(fn () => ClientSurveyTemplate::where('slug', 'gimnasio-general')->value('id'))
                                            ->searchable()
                                            ->preload()
                                            ->required()
                                            ->live(),

                                        TextInput::make('title')
                                            ->label('Título de la encuesta')
                                            ->placeholder('Levantamiento — Nombre del Gimnasio')
                                            ->helperText(new \Illuminate\Support\HtmlString('<small>Levantamiento — Nombre del Gimnasio</small>'))
                                            ->required()
                                            ->maxLength(255)
                                            ->live(debounce: 700)
                                            ->columnSpanFull(),

                                        ToggleButtons::make('status')
                                            ->label('Estado')
                                            ->options(ClientSurvey::STATUS_LABELS)
                                            ->inline()
                                            ->grouped(false)
                                            ->default(ClientSurvey::STATUS_IN_PROGRESS)
                                            ->required()
                                            ->live()
                                            ->columnSpanFull(),

                                        Toggle::make('public_enabled')
                                            ->label('Enlace público activo')
                                            ->default(true)
                                            ->live(),
                                    ]),
                            ]),

                        ...SurveySchemaBuilder::buildWizardSteps($template, [
                            Section::make('Notas Internas para Presupuesto')
                                ->description('Observaciones comerciales, riesgos técnicos y estimación preliminar.')
                                ->schema([
                                    Textarea::make('internal_notes')
                                        ->label('Notas internas para armar presupuesto')
                                        ->rows(4)
                                        ->autosize()
                                        ->placeholder('Observaciones comerciales, riesgos técnicos, estimación preliminar...')
                                        ->helperText(new \Illuminate\Support\HtmlString('<small>Observaciones comerciales, riesgos técnicos, estimación preliminar...</small>'))
                                        ->live(debounce: 700)
                                        ->columnSpanFull(),
                                ]),
                        ]),
                    ];
                })
                    ->skippable()
                    ->persistStepInQueryString()
                    ->columnSpanFull(),
            ]);
    }
}
