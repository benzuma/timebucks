<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TelegramAnnouncementResource\Pages;
use App\Filament\Resources\TelegramAnnouncementResource\RelationManagers;
use App\Models\TelegramAnnouncement;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TelegramAnnouncementResource extends Resource
{
    protected static ?string $model = TelegramAnnouncement::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('description'),
                Textarea::make('content')->rows(20),
                Toggle::make('active')->default(true),
                FileUpload::make('images')->image()->imageEditor()->multiple(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('images'),
                TextColumn::make('description')->searchable(),
                TextColumn::make('content')->words(2)->searchable(),
                ToggleColumn::make('active'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([

                    BulkAction::make('Activate')->color('success')->icon('heroicon-o-circle-stack')
                        ->action(fn(Collection $records) => $records->each->update(['active' => true]))
                        ->deselectRecordsAfterCompletion(),


                    BulkAction::make('Deactivate')->color('warning')->icon('heroicon-o-circle-stack')
                        ->action(fn(Collection $records) => $records->each->update(['active' => false]))
                        ->deselectRecordsAfterCompletion(),

                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTelegramAnnouncements::route('/'),
            'create' => Pages\CreateTelegramAnnouncement::route('/create'),
            'edit' => Pages\EditTelegramAnnouncement::route('/{record}/edit'),
        ];
    }
}
