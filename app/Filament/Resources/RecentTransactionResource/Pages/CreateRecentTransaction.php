<?php

namespace App\Filament\Resources\RecentTransactionResource\Pages;

use App\Filament\Resources\RecentTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRecentTransaction extends CreateRecord
{
    protected static string $resource = RecentTransactionResource::class;
}
