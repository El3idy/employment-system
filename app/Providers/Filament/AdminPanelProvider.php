<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\LatestJobsWidget;
use App\Filament\Widgets\LatestUsersWidget;
use App\Filament\Widgets\StatsOverviewWidget;
use App\Filament\Widgets\TopJobsChartWidget;
use App\Filament\Widgets\UserDistributionChartWidget;
use App\Filament\Widgets\UserRegistrationChartWidget;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            // ->authGuard("")
            ->login()
            ->globalSearch(false)
            ->brandName('Employment System')
            ->colors([
                'primary' => \Filament\Support\Colors\Color::hex('#eab308'),
                'gray' => \Filament\Support\Colors\Color::Slate,
            ])
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_AFTER,
                fn(): string => Blade::render('
                <div class="text-center mt-6">
                    <a href="{{ url(\'/\') }}" class="text-sm text-primary-500 hover:text-primary-400 hover:underline font-medium transition">
                        &larr; Return to main website
                    </a>
                </div>
            ')
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\\Filament\\Widgets')
            ->widgets([
                StatsOverviewWidget::class,
                UserRegistrationChartWidget::class,
                UserDistributionChartWidget::class,
                TopJobsChartWidget::class,
                LatestJobsWidget::class,
                LatestUsersWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}