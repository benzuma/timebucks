<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ReferralResource\Pages;
use App\Filament\Resources\ReferralResource\RelationManagers;
use App\Models\Referral;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Components\DateTimePicker;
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

class ReferralResource extends Resource
{
    protected static ?string $model = Referral::class;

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
                // Select::make('referrer_id')
                //     ->options(User::all()->pluck('email', 'id'))
                //     ->searchable(),

                Select::make('referrer_id')->label('Referred By')
                    ->relationship(
                        name: 'referredBy',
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

                // TextInput::make('clicks'),
                TextInput::make('code'),
                TextInput::make('completed'),
                Toggle::make('has_postpaid_loan'),
                DateTimePicker::make('created_at'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.email')->searchable()->copyable()->sortable(),
                TextColumn::make('user.ip_address')->searchable()->copyable()->sortable(),
                TextColumn::make('user.name')->label('Nom')->searchable()->copyable()->sortable(),
                TextColumn::make('referredBy.email')->searchable()->copyable()->sortable(),
                // TextColumn::make('clicks')->searchable()->copyable()->sortable(),
                ToggleColumn::make('completed')->searchable()->sortable(),
                TextColumn::make('code')->searchable()->copyable()->sortable(),
                TextColumn::make('created_at')->searchable()->copyable()->sortable()->since(),
                ToggleColumn::make('has_postpaid_loan')->sortable(),

            ])->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('Modifier'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()->label('Supprimer'),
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
            'index' => Pages\ListReferrals::route('/'),
            'create' => Pages\CreateReferral::route('/create'),
            'edit' => Pages\EditReferral::route('/{record}/edit'),
        ];
    }
}
