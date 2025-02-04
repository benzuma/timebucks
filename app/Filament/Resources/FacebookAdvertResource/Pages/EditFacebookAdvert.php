<?php

namespace App\Filament\Resources\FacebookAdvertResource\Pages;

use App\Filament\Resources\FacebookAdvertResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFacebookAdvert extends EditRecord
{
    protected static string $resource = FacebookAdvertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
