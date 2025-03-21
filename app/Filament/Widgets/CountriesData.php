<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class CountriesData extends ChartWidget
{
    private $countryCount = 20;
    protected static ?string $heading = 'Top countries';
    protected static ?int $sort = 2;
    protected static ?string $pollingInterval = '200s';

    protected static ?array $options = [
        'plugins' => [
            'legend' => [
                'display' => false,
            ],

            "tooltip" => [
                'enabled' => true,
                // callbacks: {
                //   // Customizing tooltip label
                //   label: function(tooltipItem) {
                //     // `tooltipItem` gives us access to the dataset and the data point
                //     let label = tooltipItem.dataset.label || '';
                //     let value = tooltipItem.raw; // The value of the specific bar

                //     // Customize the tooltip content
                //     return `${label}: $${value}`;
                //   },
                //   // You can also customize the title if needed
                //   title: function(tooltipItem) {
                //     // You could return additional custom information based on the index
                //     return 'Month: ' + tooltipItem[0].label;
                //   }
                // }
            ]
        ],
    ];


    public static function canView(): bool
    {
        return  in_array(auth()->user()->email, config('app.superadmins'));
    }

    protected function getData(): array
    {
        $topCountries = User::select('countries.name as country_name', DB::raw('COUNT(users.id) as user_count'))
            ->join('countries', 'users.country_id', '=', 'countries.id')
            ->where('users.created_at', '>=', Carbon::now()->subDays(10))
            ->groupBy('countries.name')
            ->orderByDesc('user_count')
            ->take($this->countryCount) // Assuming you want top 12 countries
            ->get();

        $colors = [];
        for ($i = 0; $i < $this->countryCount; $i++) {
            array_push($colors, fake()->hexColor);
        }


        // Format data for the chart
        $labels = $topCountries->pluck('country_name')->toArray();
        $data = $topCountries->pluck('user_count')->toArray();

        // Prepare the chart data
        $chartData = [
            'datasets' => [
                [
                    'label' => 'Users by Country',
                    'data' => $data,
                    'backgroundColor' => $colors,
                    'hoverOffset' => 8,
                    'borderColor' => 'transparent'

                ],
            ],
            'labels' => $labels,
        ];

        return $chartData;
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
