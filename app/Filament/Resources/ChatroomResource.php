<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChatroomResource\Pages;
use App\Filament\Resources\ChatroomResource\RelationManagers;
use App\Models\Chatroom;
use Dom\Text;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ChatroomResource extends Resource
{
    protected static ?string $model = Chatroom::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('message')->searchable()->words(2),
                TextColumn::make('created_at')->searchable()->sortable(),
                TextColumn::make('status_text'),
                TextColumn::make('flag_reason')
            ])
            ->filters([
                //
            ])->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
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
            'index' => Pages\ListChatrooms::route('/'),
            'create' => Pages\CreateChatroom::route('/create'),
            'edit' => Pages\EditChatroom::route('/{record}/edit'),
        ];
    }
}
