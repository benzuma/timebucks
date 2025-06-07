<?php

namespace App\Filament\Resources\ChatroomResource\Pages;

use App\Filament\Resources\ChatroomResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditChatroom extends EditRecord
{
    protected static string $resource = ChatroomResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
