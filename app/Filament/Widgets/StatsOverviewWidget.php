<?php

namespace App\Filament\Widgets;

use App\Models\Application;
use App\Models\Job;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverviewWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalUsers        = User::count();
        $totalJobs         = Job::count();
        $totalApplications = Application::count();

        $usersThisMonth = User::where('created_at', '>=', now()->subDays(30))->count();
        $jobsThisMonth  = Job::where('created_at', '>=', now()->subDays(30))->count();
        $appsThisMonth  = Application::where('created_at', '>=', now()->subDays(30))->count();

        return [
            Stat::make('Total Users', number_format($totalUsers))
                ->description($usersThisMonth . ' new users this month')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success')
                ->icon('heroicon-o-users'),

            Stat::make('Total Jobs Posted', number_format($totalJobs))
                ->description($jobsThisMonth . ' new jobs this month')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('info')
                ->icon('heroicon-o-briefcase'),

            Stat::make('Total Applications', number_format($totalApplications))
                ->description($appsThisMonth . ' new applications this month')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('warning')
                ->icon('heroicon-o-document-text'),
        ];
    }
}
