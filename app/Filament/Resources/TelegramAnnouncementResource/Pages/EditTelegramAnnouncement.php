<?php

namespace App\Filament\Resources\TelegramAnnouncementResource\Pages;

use App\Filament\Resources\TelegramAnnouncementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTelegramAnnouncement extends EditRecord
{
    protected static string $resource = TelegramAnnouncementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
