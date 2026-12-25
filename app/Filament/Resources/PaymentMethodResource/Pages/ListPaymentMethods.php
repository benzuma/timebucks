<?php

namespace App\Filament\Resources\PaymentMethodResource\Pages;

use App\Filament\Resources\PaymentMethodResource;
use Database\Seeders\PopularPaymentMethodsSeeder;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Artisan;

class ListPaymentMethods extends ListRecords
{
    protected static string $resource = PaymentMethodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('reloadPopularMethods')
                ->label('Reload popular methods')
                ->icon('heroicon-o-arrow-path')
                ->requiresConfirmation()
                ->modalHeading('Reload popular payout methods')
                ->modalDescription('This will add a local payout rail for every country that does not already have one and backfill currency, limits and fees on existing methods. Existing values are never overwritten. Safe to run repeatedly.')
                ->action(function (): void {
                    Artisan::call('db:seed', [
                        '--class' => PopularPaymentMethodsSeeder::class,
                        '--force' => true,
                    ]);

                    Notification::make()
                        ->title('Popular methods reloaded')
                        ->body('Every country now has a local payout rail.')
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make(),
        ];
    }
}
