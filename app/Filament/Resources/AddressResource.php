<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AddressResource\Pages;
use App\Filament\Resources\AddressResource\RelationManagers;
use App\Models\Address;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class AddressResource extends Resource
{
    protected static ?string $model = Address::class;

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

                KeyValue::make('data')
            ]);
    }

    public static function table(Table $table): Table
    {
        // dd(($table));
        return $table
            ->columns([
                TextColumn::make('user.email')->copyable()->searchable(),
                TextColumn::make('data.city')->label('city'),
                TextColumn::make('data.region')->label('region'),
                TextColumn::make('data.country')->label('Country'),
                TextColumn::make('data.timezone')->label('timezone'),
                TextColumn::make('data.loc')->label('cordinates')->copyable(),
            ])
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
            'index' => Pages\ListAddresses::route('/'),
            'create' => Pages\CreateAddress::route('/create'),
            'edit' => Pages\EditAddress::route('/{record}/edit'),
        ];
    }
}
