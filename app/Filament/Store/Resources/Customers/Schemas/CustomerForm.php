<?php

namespace App\Filament\Store\Resources\Customers\Schemas;

use App\Models\Customer;
use Filament\Facades\Filament;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rule;

class CustomerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Dados do cliente')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nome')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label('E-mail')
                        ->email()
                        ->required()
                        ->maxLength(255)
                        ->rules(fn (?Customer $record): array => [
                            Rule::unique('customers', 'email')
                                ->where(
                                    'store_id',
                                    Filament::getTenant()->getKey(),
                                )
                                ->ignore($record?->getKey()),
                        ]),

                    TextInput::make('phone')
                        ->label('Telefone')
                        ->tel()
                        ->maxLength(255),

                    Select::make('status')
                        ->label('Status')
                        ->options([
                            'active' => 'Ativo',
                            'inactive' => 'Inativo',
                        ])
                        ->default('active')
                        ->required(),

                    TextInput::make('password')
                        ->label('Senha')
                        ->password()
                        ->revealable()
                        ->required(fn (string $operation): bool => $operation === 'create')
                        ->dehydrated(fn (?string $state): bool => filled($state))
                        ->helperText(
                            'No cadastro, informe uma senha. Na edição, deixe em branco para manter a senha atual.',
                        )
                        ->columnSpanFull(),
                ]),
        ]);
    }
}