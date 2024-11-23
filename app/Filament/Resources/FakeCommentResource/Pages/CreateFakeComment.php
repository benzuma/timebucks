<?php

namespace App\Filament\Resources\FakeCommentResource\Pages;

use App\Filament\Resources\FakeCommentResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateFakeComment extends CreateRecord
{
    protected static string $resource = FakeCommentResource::class;
}
