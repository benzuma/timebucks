<?php

namespace App\Filament\Resources\RecentTransactionResource\Pages;

use App\Filament\Resources\RecentTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRecentTransactions extends ListRecords
{
    protected static string $resource = RecentTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
