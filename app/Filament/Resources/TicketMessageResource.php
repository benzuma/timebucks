<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TicketMessageResource\Pages;
use App\Filament\Resources\TicketMessageResource\RelationManagers;
use App\Models\TicketMessage;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TicketMessageResource extends Resource
{
    protected static ?string $model = TicketMessage::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('sent_by')->label('Sender')
                    ->relationship(
                        name: 'sentBy',
                        titleAttribute: 'email',
                        // modifyQueryUsing: fn (Builder $query) => $query->limit(10),
                    )
                    // ->options(User::limit(10)->get()->pluck('email', 'id'))
                    // ->preload()
                    ->searchable()
                    ->getSearchResultsUsing(
                        fn(string $search): array => User::where('email', 'like', "%{$search}%")
                            ->limit(10)
                            ->get()
                            ->pluck('email', 'id')->toArray()
                    ),

                Select::make('ticket_id')->label('Ticket')
                    ->relationship(
                        name: 'ticket',
                        titleAttribute: 'subject',
                        // modifyQueryUsing: fn (Builder $query) => $query->limit(10),
                    )
                    // ->options(User::limit(10)->get()->pluck('email', 'id'))
                    // ->preload()
                    ->searchable()
                    ->getSearchResultsUsing(
                        fn(string $search): array => User::where('subject', 'like', "%{$search}%")
                            ->limit(10)
                            ->get()
                            ->pluck('subject', 'id')->toArray()
                    ),
                RichEditor::make('content'),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('attachments'),
                TextColumn::make('ticket.user.email')->searchable(),
                TextColumn::make('sentBy.email'),
                TextColumn::make('ticket.subject')->words(5),
                TextColumn::make('content')->words(5)->searchable()->copyable(),

                ToggleColumn::make('viewed'),
                TextColumn::make('created_at')->since(),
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
            'index' => Pages\ListTicketMessages::route('/'),
            'create' => Pages\CreateTicketMessage::route('/create'),
            'edit' => Pages\EditTicketMessage::route('/{record}/edit'),
        ];
    }
}
