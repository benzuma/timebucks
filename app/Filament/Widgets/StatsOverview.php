<?php

namespace App\Filament\Widgets;

use App\Models\Referral;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{

    protected $totalDeposits = 0;
    protected static ?string $pollingInterval = '120s';

    protected function getStats(): array
    {

        $this->totalDeposits = Transaction::where('status', Transaction::PROCESSING)
            ->where(function ($query) {
                return $query->where('type', Transaction::PLAN_SUBSCRIPTION)
                    ->orWhere('type', Transaction::TAX)
                    ->orWhere('type', Transaction::MANUAL_WITHDRAWAL);
            })
            ->sum('amount');;

        // $depositsData = $this->getPaymentsData();
        return [
            Stat::make('Total users', User::count()),
            Stat::make('Total users today', User::where('created_at', '>', today())->count()),
            Stat::make('Total videos', Video::count()),
            Stat::make('Total crypto deposits', $this->totalDeposits),
            Stat::make('Active users', Referral::where('completed', true)->count()),
            Stat::make('Pending withdrawals count', Transaction::where('status', Transaction::PENDING)->where('type', Transaction::WITHDRAW)->count()),
            // Stat::make('Total users today', User::where('created_at', '>', today())->count()),

            // ...$depositsData,
        ];
    }


    public static function canView(): bool
    {
        return  in_array(auth()->user()->email, config('app.superadmins'));
    }




    protected function getPaymentsData()
    {

        $endDate = Carbon::now();
        $startDate = Carbon::now()->day(5)->month(2);

        $transactions = Transaction::where(function ($query) {
            return $query->where('type', Transaction::PLAN_SUBSCRIPTION)
                ->orWhere('type', Transaction::TAX)
                ->orWhere('type', Transaction::MANUAL_WITHDRAWAL)
                ->orWhere('type', Transaction::REFERRAL_PLANS);
        })
            ->where('status', Transaction::PROCESSING)
            // ->whereBetween('created_at', [$startDate, $endDate])
            ->get()
            ->groupBy(function ($transaction) {
                return $transaction->created_at->format('Y-m-d');
            })
            ->map(function ($transactionsForDay, $date) {
                $totalAmount = $transactionsForDay->sum('amount');
                return [
                    'date' => strtolower(Carbon::parse($date)->format('jS F')),
                    'amount' => $totalAmount,
                ];
            })
            ->values();
        $data = [];

        foreach ($transactions as $transaction) {
            $stat = Stat::make('Deposits on ' .  $transaction['date'], $transaction['amount']);
            $this->totalDeposits += $transaction['amount'];
            array_push($data,  $stat);
        }

        return $data;
    }
}
