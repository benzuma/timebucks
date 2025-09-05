<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TransactionResource\Pages;
use App\Filament\Resources\TransactionResource\RelationManagers;
use App\Models\Transaction;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TransactionResource extends Resource
{
    protected static ?string $model = Transaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')->label('User')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'email',
                        // modifyQueryUsing: fn (Builder $query) => $query->limit(10),
                    )
                    // ->preload()
                    ->searchable()
                    ->getSearchResultsUsing(
                        fn(string $search): array => User::where('email', 'like', "%{$search}%")
                            ->limit(10)
                            ->get()
                            ->pluck('email', 'id')->toArray()
                    ),
                TextInput::make('amount')->rules('required'),
                TextInput::make('code')->rules('required'),


                TextInput::make('method')->rules('required'),
                TextInput::make('address')->rules('required'),
                Select::make('type')->options(Transaction::TYPE_TEXT)->native(false),
                Select::make('status')->options(Transaction::STATUS_TEXT)->native(false),

                KeyValue::make('data'),
                DateTimePicker::make('created_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('amount')->sortable(),
                TextColumn::make('user.email')->searchable()->copyable(),
                TextColumn::make('method'),

                TextColumn::make('status_text'),
                TextColumn::make('type_text'),
                TextColumn::make('code')->copyable()->searchable(),

                TextColumn::make('address')->searchable(),
                TextColumn::make('approved_at')->since(),
                TextColumn::make('created_at')->since()->sortable(),

            ])->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('type')->label('TYPE')->options(Transaction::TYPE_TEXT)->searchable(),

                SelectFilter::make('status')->label('STATUS')->options(Transaction::STATUS_TEXT)->searchable(),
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
            'index' => Pages\ListTransactions::route('/'),
            'create' => Pages\CreateTransaction::route('/create'),
            'edit' => Pages\EditTransaction::route('/{record}/edit'),
        ];
    }
}
