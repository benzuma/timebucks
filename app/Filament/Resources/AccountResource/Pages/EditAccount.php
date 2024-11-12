<?php

namespace App\Filament\Resources\AccountResource\Pages;

use App\Filament\Resources\AccountResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditAccount extends EditRecord
{
    protected static string $resource = AccountResource::class;


    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        if ($record->active != $data['active'] && $data['active'] == true) {
            $data['activated_at'] = now();
        } else if ($record->active != $data['active'] && $data['active'] == false) {
            $data['activated_at'] = null;
        }

        $record->update($data);
        return $record;
    }
}
