<?php

namespace App\Filament\Resources\FakeCommentResource\Pages;

use App\Filament\Resources\FakeCommentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListFakeComments extends ListRecords
{
    protected static string $resource = FakeCommentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
