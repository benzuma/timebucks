<?php

namespace App\Filament\Resources\RecentTransactionResource\Pages;

use App\Filament\Resources\RecentTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRecentTransaction extends EditRecord
{
    protected static string $resource = RecentTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
