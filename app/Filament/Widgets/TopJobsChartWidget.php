<?php

namespace App\Filament\Widgets;

use App\Models\Job;
use Filament\Widgets\ChartWidget;

class TopJobsChartWidget extends ChartWidget
{
    protected static ?int $sort = 4;

    protected ?string $heading = 'Most Applied Jobs';
    protected ?string $maxHeight = '250px';
    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $jobs = Job::withCount('applications')
            ->orderByDesc('applications_count')
            ->limit(8)
            ->get();

        if ($jobs->isEmpty()) {
            return [
                'datasets' => [['label' => 'Applications', 'data' => [0]]],
                'labels'   => ['No jobs yet'],
            ];
        }

        $labels = $jobs->map(fn($j) => mb_strimwidth($j->title, 0, 28, '…'))->toArray();
        $data   = $jobs->pluck('applications_count')->toArray();

        $colors = array_map(
            fn($i) => 'rgba(245,' . max(100, 158 - $i * 12) . ',' . min(200, 11 + $i * 20) . ',0.85)',
            range(0, count($data) - 1)
        );

        return [
            'datasets' => [
                [
                    'label'           => 'Applications',
                    'data'            => $data,
                    'backgroundColor' => $colors,
                    'borderRadius'    => 6,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales'  => ['y' => ['beginAtZero' => true, 'ticks' => ['stepSize' => 1]]],
        ];
    }
}
