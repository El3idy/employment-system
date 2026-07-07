<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Jobs\JobResource;
use App\Models\Job;
use Filament\Actions\Action;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestJobsWidget extends BaseWidget
{
    protected static ?int $sort = 5;

    protected static ?string $heading = 'Latest Jobs';

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Job::query()
                    ->with('employer')
                    ->withCount('applications')
                    ->latest()
                    ->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Job Title')
                    ->weight('bold')
                    ->searchable(),
                Tables\Columns\TextColumn::make('employer.name')
                    ->label('Employer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('location')
                    ->label('Location')
                    ->icon('heroicon-o-map-pin'),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'open'   => 'success',
                        'closed' => 'danger',
                        default  => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state)),
                Tables\Columns\TextColumn::make('applications_count')
                    ->label('Applications')
                    ->badge()
                    ->color('warning'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Posted')
                    ->dateTime('M d, Y'),
            ])
            ->recordUrl(fn (Job $record): string => JobResource::getUrl('edit', ['record' => $record]))
            ->paginated(false);
    }
}
