<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class DepositsAnalysis extends ChartWidget
{

    protected static ?string $heading = 'Chart';
    protected static ?string $pollingInterval = '200s';
    protected static ?int $sort = 3;

    public static function canView(): bool
    {
        return false;
        return  in_array(auth()->user()->email, config('app.superadmins'));
    }

    protected function getData(): array
    {
        $now = Carbon::now();
        $usersPerMonth = [];
        $months = [];

        self::$heading = "Deposits in the last 19 months.";

        // Iterate through each of the last 19 months (including current)
        for ($i = 19; $i >= 0; $i--) {
            // Get the start and end of the month
            $startOfMonth = $now->copy()->subMonths($i)->startOfMonth();
            $endOfMonth   = $now->copy()->subMonths($i)->endOfMonth();

            // Sum deposits for the month
            $usersCount = Transaction::whereBetween('updated_at', [$startOfMonth, $endOfMonth])
                ->where('status', Transaction::PROCESSING)
                ->whereNot('type', Transaction::WITHDRAW)
                ->sum('amount');

            $usersPerMonth[] = $usersCount;
            $months[] = $startOfMonth->format('M Y'); // e.g. "Jan 2024"
        }

        $chartData = [
            'datasets' => [
                [
                    'label' => 'Total deposits',
                    'data' => $usersPerMonth,
                    'fill' => false,
                    'borderColor' => 'yellow',
                    'backgroundColor' => 'rgba(255, 255, 0, 0.5)',
                ],
            ],
            'labels' => $months,
        ];

        return $chartData;
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
