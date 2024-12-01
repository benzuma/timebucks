<?php

namespace App\Filament\Widgets;

use App\Models\Transaction;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class DailyDeposits extends ChartWidget
{
    protected static ?string $heading = 'Chart';
    protected static ?string $pollingInterval = '200s';
    protected static ?int $sort = 3;



    public static function canView(): bool
    {
        return  in_array(auth()->user()->email, config('app.superadmins'));
    }

    protected function getData(): array
    {
        $now = Carbon::now();
        $usersPerDay = [];
        $days = [];
        $activeUsersCount = [];


        self::$heading = "Deposits in the last 19 days.";

        // Iterate through each of the last 7 days
        for ($i =  19; $i >= 0; $i--) {
            // Get the date for the current day
            $date = $now->copy()->subDays($i)->format('Y-m-d');

            // Get the count of users registered on the current day
            $usersCount = Transaction::whereDate('approved_at', $date)
                ->where('status', Transaction::PROCESSING)
                ->where(function ($query) {
                    return $query->where('type', Transaction::PLAN_SUBSCRIPTION)
                        ->orWhere('type', Transaction::TAX)
                        ->orWhere('type', Transaction::REFERRAL_PLANS)
                        ->orWhere('type', Transaction::MANUAL_WITHDRAWAL);
                        ->orWhere('type', Transaction::WITHDRAWAL_TRACKING);
                })
                ->sum('amount');

            // Add the users count to the array
            $usersPerDay[] = $usersCount;
            // Add the day to the days array
            $days[] = $now->copy()->subDays($i)->format('dS');
        }

        // Prepare the data in the format for the bar chart
        $chartData = [
            'datasets' => [
                [
                    'label' => 'Total deposits',
                    'data' => $usersPerDay,
                    'fill' => false,
                    'borderColor' => 'yellow',
                    'backgroundColor' => 'rgba(255, 255, 0, 0.5)', // Yellow with 50% opacity
                ],
            ],
            'labels' => $days,
        ];

        // Return the formatted data
        return $chartData;
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
