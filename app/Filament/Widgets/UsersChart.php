<?php

namespace App\Filament\Widgets;

use App\Models\Referral;
use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class UsersChart extends ChartWidget
{
    protected static ?string $heading = 'Users in the last 19 days';
    protected static ?int $sort = 2;
    protected static ?string $pollingInterval = '200s';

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

        $firstUser =  User::query()->oldest()->first();
        $totalDays = ((int) Carbon::parse($firstUser['created_at'])->diffInDays()) + 1;
        self::$heading = "Users in the last 19 days.";

        // Iterate through each of the last 7 days
        for ($i =  19; $i >= 0; $i--) {
            // Get the date for the current day
            $date = $now->copy()->subDays($i)->format('Y-m-d');

            // Get the count of users registered on the current day
            $usersCount = User::whereDate('created_at', $date)->count();

            // Add the users count to the array
            $usersPerDay[] = $usersCount;


            $activeUsersCount[] =  Referral::whereDate('created_at', $date)->where('completed', true)->count();

            // Add the day to the days array
            $days[] = $now->copy()->subDays($i)->format('dS');
        }

        // Prepare the data in the format for the bar chart
        $chartData = [
            'datasets' => [
                [
                    'label' => 'Total Users',
                    'data' => $usersPerDay,
                    'fill' => false,
                    'borderColor' => 'yellow',
                    'backgroundColor' => 'rgba(255, 255, 0, 0.5)', // Yellow with 50% opacity
                ],

                [
                    'label' => 'Active Users',
                    'data' => $activeUsersCount,
                    'fill' => false,
                    'borderColor' => 'green',
                    'backgroundColor' => 'rgba(0, 128, 0, 0.5)', // Green with 50% opacity
                ],
            ],
            'labels' => $days,
        ];

        // Return the formatted data
        return $chartData;
    }

    protected function getType(): string
    {
        return 'line';
    }
}
