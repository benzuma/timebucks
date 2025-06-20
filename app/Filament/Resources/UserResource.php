<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\Country;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                DateTimePicker::make('created_at')->rules('required'),
                TextInput::make('email')->rules('required'),
                TextInput::make('name')->rules('required'),
                TextInput::make('ip_address'),
                TextInput::make('pass'),
                // TextInput::make('service_worker_token'),
                Select::make('country_id')->label('Country')->options(Country::get()->pluck('name', 'id'))->searchable()
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('email')->searchable()->copyable(),
                TextColumn::make('pass')->searchable()->copyable(),
                // TextColumn::make('referrees_exists')->copyable()->sortable()->exists('referrees'),
                TextColumn::make('name')->searchable(),
                TextColumn::make('ip_address')->searchable()->sortable()->copyable(),
                TextColumn::make('country.name'),
                TextColumn::make('service_worker_token')->sortable()->copyable()->limit(10),
                TextColumn::make('created_at')->since()->searchable(),
                TextColumn::make('telegram_chat_id'),
                TextColumn::make('uuid')->copyable()->searchable(),
                TextColumn::make('web_push')->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'draft' => 'gray',
                        'reviewing' => 'warning',
                        'SUBSCRIBED' => 'success',
                        'NOT SUBSCRIBED' => 'danger',
                    })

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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
