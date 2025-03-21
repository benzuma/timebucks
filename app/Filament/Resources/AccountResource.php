<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountResource\Pages;
use App\Filament\Resources\AccountResource\RelationManagers;
use App\Models\Account;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AccountResource extends Resource
{
    protected static ?string $model = Account::class;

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

                KeyValue::make('payment_wallets')->keyLabel('network')->valueLabel('address')->reorderable(),

                TextInput::make('watch_time'),
                TextInput::make('balance'),
                TextInput::make('cleared_tracking_error'),

                Toggle::make('active'),

                DateTimePicker::make('payment_wallets_updated_at'),
                DateTimePicker::make('withdraw_tracking_countdown_date')


            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.email')->searchable()->sortable()->copyable(),
                TextColumn::make('balance')->sortable(),
                TextColumn::make('watch_time'),
                TextColumn::make('total_deposit'),

                ToggleColumn::make('active')
                    ->disabled(!in_array(auth()->user()->email, config('app.superadmins')))

                    ->beforeStateUpdated(function ($record, $state) {
                        if ($record['active'] != $state && $state == true) {
                            $record->update([
                                'activated_at' => now(),
                            ]);
                        } else if ($record['active'] != $state && $state == false) {
                            $record->update([
                                'activated_at' => null,
                            ]);
                        }
                    })
                    ->afterStateUpdated(function ($record, $state) {
                        // Runs after the state is saved to the database.
                    }),
                TextColumn::make('payment_wallets')->searchable(),
                TextColumn::make('activated_at'),
                TextColumn::make('cleared_tracking_error'),
                TextColumn::make('withdraw_tracking_countdown_date'),

                TextColumn::make('created_at')->since()->searchable(),
                TextColumn::make('payment_wallets_updated_at')->date(),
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
            'index' => Pages\ListAccounts::route('/'),
            'create' => Pages\CreateAccount::route('/create'),
            'edit' => Pages\EditAccount::route('/{record}/edit'),
        ];
    }
}
