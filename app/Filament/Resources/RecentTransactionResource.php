<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RecentTransactionResource\Pages;
use App\Filament\Resources\RecentTransactionResource\RelationManagers;
use App\Models\RecentTransaction;
use Filament\Forms;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RecentTransactionResource extends Resource
{
    protected static ?string $model = RecentTransaction::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                KeyValue::make('data')->keyLabel('Key')->valueLabel('Value')->reorderable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([])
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
            'index' => Pages\ListRecentTransactions::route('/'),
            'create' => Pages\CreateRecentTransaction::route('/create'),
            'edit' => Pages\EditRecentTransaction::route('/{record}/edit'),
        ];
    }
}
