<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChatroomResource\Pages;
use App\Filament\Resources\ChatroomResource\RelationManagers;
use App\Models\Chatroom;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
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
                Textarea::make('message'),
                // TextInput::make('sender_id'),
                // TextInput::make('conversation_id'),
                // Select::make('type')->options(Chatroom::TYPE_TEXT),
                // Select::make('user_id')->label('User')
                //     ->relationship(
                //         name: 'user',
                //         titleAttribute: 'email',
                //     )
                //     ->preload()
                //     ->searchable()
                //     ->getSearchResultsUsing(
                //         fn(string $search): array => User::where('email', 'like', "%{$search}%")
                //             ->limit(10)
                //             ->get()
                //             ->pluck('email', 'id')->toArray()
                //     ),

                // KeyValue::make('data'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('message')->words(2)->searchable(),
                TextColumn::make('created_at')->date(null, 'Africa/Nairobi'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])->defaultSort('created_at', 'desc')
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
