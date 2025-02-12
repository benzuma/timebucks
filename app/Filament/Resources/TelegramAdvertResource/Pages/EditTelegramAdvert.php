<?php

namespace App\Filament\Resources\TelegramAdvertResource\Pages;

use App\Filament\Resources\TelegramAdvertResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTelegramAdvert extends EditRecord
{
    protected static string $resource = TelegramAdvertResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
