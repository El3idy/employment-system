<?php

namespace App\Filament\Resources\Jobs\Schemas;

use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class JobForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('employer_id')
                ->label('Employer')
                ->options(User::role('employer')->pluck('name', 'id'))
                ->searchable()
                ->required(),

            TextInput::make('title')
                ->label('Job Title')
                ->required()
                ->maxLength(255),

            Textarea::make('description')
                ->label('Description')
                ->required()
                ->rows(4)
                ->columnSpanFull(),

            TextInput::make('location')
                ->label('Location')
                ->maxLength(255),

            TextInput::make('salary')
                ->label('Salary')
                ->maxLength(255),

            Select::make('status')
                ->label('Status')
                ->options(['open' => 'Open', 'closed' => 'Closed'])
                ->default('open')
                ->required(),
        ]);
    }
}
