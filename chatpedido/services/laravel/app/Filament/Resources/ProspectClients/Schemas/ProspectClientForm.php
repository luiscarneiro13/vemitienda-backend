<?php

namespace App\Filament\Resources\ProspectClients\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProspectClientForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos del Cliente Prospecto')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre del negocio / cliente')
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
                        TextInput::make('country')
                            ->label('País (ISO-2)')
                            ->default('VE')
                            ->maxLength(10),
                        TextInput::make('industry')
                            ->label('Rubro / Industria')
                            ->default('gimnasio')
                            ->maxLength(100),
                        Textarea::make('notes')
                            ->label('Notas')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
