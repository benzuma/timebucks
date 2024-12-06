<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketResource\Pages;
use App\Filament\Resources\TicketResource\RelationManagers;
use App\Models\Ticket;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TicketResource extends Resource
{
    protected static ?string $model = Ticket::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make(Ticket::SENDER_COLUMN)->label('Sender')
                    ->options(User::limit(10)->get()->pluck('email', 'id'))
                    // ->preload()
                    ->searchable()
                    ->getSearchResultsUsing(
                        fn(string $search): array => User::where('email', 'like', "%{$search}%")
                            ->limit(10)
                            ->get()
                            ->pluck('email', 'id')->toArray()
                    ),

                Select::make(Ticket::RECEIVER_COLUMN)->label('Receiver')
                    ->options(User::limit(10)->get()->pluck('email', 'id'))
                    ->searchable()
                    ->getSearchResultsUsing(
                        fn(string $search): array => User::where('email', 'like', "%{$search}%")
                            ->limit(10)
                            ->get()
                            ->pluck('email', 'id')->toArray()
                    ),

                Textarea::make('content'),
                FileUpload::make('attachment')->image(),
                Toggle::make('viewed'),
                Toggle::make('seen_by_admin'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.email')->searchable()->sortable(),
                TextColumn::make('subject')->searchable(),
                TextColumn::make('message_count'),
                // TextColumn::make('viewed_by_admin'),
                TextColumn::make('created_at')->sortable()->since(),
                ToggleColumn::make('seen_by_admin')->sortable(),

            ])->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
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
            'index' => Pages\ListTickets::route('/'),
            'create' => Pages\CreateTicket::route('/create'),
            'edit' => Pages\EditTicket::route('/{record}/edit'),
        ];
    }
}
