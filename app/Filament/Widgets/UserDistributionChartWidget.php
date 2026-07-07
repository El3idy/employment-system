<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;

class UserDistributionChartWidget extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'User Distribution';
    protected ?string $maxHeight = '250px';
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $employers = User::role('employer')->count();
        $employees = User::role('employee')->count();
        $admins    = User::role('admin')->count();
        $others    = User::count() - $employers - $employees - $admins;

        $data   = [];
        $labels = [];
        $colors = [];

        if ($employers > 0) {
            $data[] = $employers;
            $labels[] = 'Employers';
            $colors[] = '#f59e0b';
        }
        if ($employees > 0) {
            $data[] = $employees;
            $labels[] = 'Employees';
            $colors[] = '#3b82f6';
        }
        if ($admins > 0) {
            $data[] = $admins;
            $labels[] = 'Admins';
            $colors[] = '#10b981';
        }
        if ($others > 0) {
            $data[] = $others;
            $labels[] = 'Others';
            $colors[] = '#6b7280';
        }

        if (empty($data)) {
            $data   = [1];
            $labels = ['No users yet'];
            $colors = ['#e5e7eb'];
        }

        return [
            'datasets' => [
                [
                    'data'            => $data,
                    'backgroundColor' => $colors,
                    'borderWidth'     => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom'],
            ],
        ];
    }
}
