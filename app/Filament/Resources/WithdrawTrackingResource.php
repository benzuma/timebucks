<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WithdrawTrackingResource\Pages;
use App\Filament\Resources\WithdrawTrackingResource\RelationManagers;
use App\Models\WithdrawTracking;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class WithdrawTrackingResource extends Resource
{
    protected static ?string $model = WithdrawTracking::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                DateTimePicker::make('countdown_date'),
                TextInput::make('cleared_error'),
                TextInput::make('clearance_speed'),
                TextInput::make('error_to_be_cleared')
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('countdown_date'),
                TextColumn::make('cleared_error'),
                TextColumn::make('clearance_speed'),
                TextColumn::make('error_to_be_cleared')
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
            'index' => Pages\ListWithdrawTrackings::route('/'),
            'create' => Pages\CreateWithdrawTracking::route('/create'),
            'edit' => Pages\EditWithdrawTracking::route('/{record}/edit'),
        ];
    }
}
