<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferralPlanResource\Pages;
use App\Filament\Resources\ReferralPlanResource\RelationManagers;
use App\Models\ReferralPlan;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ReferralPlanResource extends Resource
{
    protected static ?string $model = ReferralPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->rules('required'),
                TextInput::make('amount')->rules('required|numeric'),
                Textarea::make('specs')->rules('required'),
                TextInput::make('count')->rules('required|numeric'),
                TextInput::make('watch_time')->rules('required|numeric'),
                FileUpload::make('image')->image()->imageEditor(),
                Toggle::make('postpaid'),
                TextInput::make('postpaid_amount'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image'),
                TextColumn::make('name'),
                TextColumn::make('amount'),
                TextColumn::make('watch_time'),
                TextColumn::make('count'),
                TextColumn::make('specs'),
                TextColumn::make('postpaid_amount'),
                ToggleColumn::make('postpaid')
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
            'index' => Pages\ListReferralPlans::route('/'),
            'create' => Pages\CreateReferralPlan::route('/create'),
            'edit' => Pages\EditReferralPlan::route('/{record}/edit'),
        ];
    }
}
