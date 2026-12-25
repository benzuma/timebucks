<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentMethodResource\Pages;
use App\Models\Country;
use App\Models\PaymentMethod;
use App\Rules\NotPhpScript;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class PaymentMethodResource extends Resource
{
    protected static ?string $model = PaymentMethod::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name'),
                FileUpload::make('image')->image()->imageEditor()->imageCropAspectRatio('16:9')
                    ->imageResizeTargetWidth('1920')
                    ->imageResizeTargetHeight('1080')
                    ->rules([new NotPhpScript])
                    ->nestedRecursiveRules([new NotPhpScript]),
                // TextInput::make('parameter'),
                KeyValue::make('parameter')->keyLabel('Input name')->valueLabel('Input type')->reorderable(),

                Toggle::make('is_available'),
                Select::make('countries')->options(Country::get()->pluck('name', 'id'))->multiple()->searchable(),
                Select::make('family')->label('Payout family')->native(false)->options([
                    'bank' => 'Bank transfer',
                    'mobile' => 'Mobile money',
                    'wallet' => 'Wallet / e-wallet',
                    'coin' => 'Cryptocurrency',
                    'card' => 'Card',
                ]),
                TextInput::make('currency')->label('Local currency')->maxLength(8)->placeholder('e.g. KES'),
                Toggle::make('is_local')->label('Pays out in local currency'),
                TextInput::make('min_usd')->label('Minimum (USD)')->numeric(),
                TextInput::make('max_usd')->label('Maximum (USD)')->numeric(),
                TextInput::make('fee_usd')->label('Flat fee (USD)')->numeric(),
                TextInput::make('fee_pct')->label('Percentage fee')->numeric()->helperText('0.01 = 1%'),
                RichEditor::make('instructions'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('family')->badge(),
                TextColumn::make('currency')->badge(),
                TextColumn::make('min_usd'),
                TextColumn::make('max_usd'),
                ToggleColumn::make('is_local')->label('Local'),
                TextColumn::make('parameter'),
                ImageColumn::make('image'),
                ToggleColumn::make('is_available'),
                TextColumn::make('instructions')->words(2),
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
            'index' => Pages\ListPaymentMethods::route('/'),
            'create' => Pages\CreatePaymentMethod::route('/create'),
            'edit' => Pages\EditPaymentMethod::route('/{record}/edit'),
        ];
    }
}
