<?php

namespace App\Filament\Resources\WithdrawTrackingResource\Pages;

use App\Filament\Resources\WithdrawTrackingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWithdrawTrackings extends ListRecords
{
    protected static string $resource = WithdrawTrackingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
