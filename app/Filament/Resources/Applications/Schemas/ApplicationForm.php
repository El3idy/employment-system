<?php

namespace App\Filament\Resources\Applications\Schemas;

use App\Models\Job;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class ApplicationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('job_id')
                ->label('Job')
                ->options(Job::pluck('title', 'id'))
                ->searchable()
                ->required()
                ->live(),

            Select::make('employee_id')
                ->label('Applicant')
                ->options(User::role('employee')->pluck('name', 'id'))
                ->searchable()
                ->required()
                ->unique(
                    table: 'applications',
                    column: 'employee_id',
                    ignoreRecord: true,
                    modifyRuleUsing: fn (Unique $rule, Get $get) => $rule->where('job_id', $get('job_id')),
                )
                ->validationMessages([
                    'unique' => 'This applicant has already applied to the selected job.',
                ]),

            Select::make('status')
                ->label('Status')
                ->options([
                    'pending'  => 'Pending',
                    'accepted' => 'Accepted',
                    'rejected' => 'Rejected',
                ])
                ->default('pending')
                ->required(),
        ]);
    }
}
