<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FakeCommentResource\Pages;
use App\Filament\Resources\FakeCommentResource\RelationManagers;
use App\Models\Comment;
use App\Models\FakeComment;
use App\Models\Video;
use Filament\Forms;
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

class FakeCommentResource extends Resource
{
    protected static ?string $model = FakeComment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Select::make('video_id')->label('Video')
                    ->relationship(
                        name: 'video',
                        titleAttribute: 'code',
                    )
                    ->searchable()
                    ->getSearchResultsUsing(
                        fn(string $search): array => Video::where('code', 'like', "%{$search}%")
                            ->limit(10)
                            ->get()
                            ->pluck('code', 'id')->toArray()
                    ),

                TextInput::make('content'),
                TextInput::make('name'),
                Select::make('type')->options(FakeComment::TYPES),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('referralPlan.name')->copyable()->searchable(),
                TextColumn::make('video.code'),
                TextColumn::make('content')->words(3),
                TextColumn::make('name'),
                TextColumn::make('type'),
            ])
            ->filters([

                SelectFilter::make('type')->label('TYPE')->options(
                    FakeComment::TYPES
                )->searchable(),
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
            'index' => Pages\ListFakeComments::route('/'),
            'create' => Pages\CreateFakeComment::route('/create'),
            'edit' => Pages\EditFakeComment::route('/{record}/edit'),
        ];
    }
}
