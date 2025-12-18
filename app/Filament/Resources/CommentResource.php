<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommentResource\Pages;
use App\Filament\Resources\CommentResource\RelationManagers;
use App\Models\Comment;
use App\Models\User;
use App\Models\Video;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\BulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CommentResource extends Resource
{
    protected static ?string $model = Comment::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('user_id')->label('User')
                    ->relationship(
                        name: 'user',
                        titleAttribute: 'email',
                    )
                    ->searchable()
                    ->getSearchResultsUsing(
                        fn(string $search): array => User::where('email', 'like', "%{$search}%")
                            ->limit(10)
                            ->get()
                            ->pluck('email', 'id')->toArray()
                    ),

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
                Toggle::make('active'),
                Select::make('type')->options(Comment::TYPES),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('referralPlan.name')->copyable()->searchable(),
                TextColumn::make('content')->copyable()->searchable(),
                TextColumn::make('type'),
                ToggleColumn::make('active'),
                TextColumn::make('user.email')->searchable(),
                TextColumn::make('video.code')->searchable()->copyable(),
                TextColumn::make('created_at')->since()->sortable(),
                TextColumn::make('flag_reason'),


            ])->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('active')->label('ACTIVE')->options(
                    [
                        0 => 'INACTIVE',
                        1 => 'ACTIVE',
                    ]
                )->searchable(),

                SelectFilter::make('type')->label('TYPE')->options(
                    Comment::TYPES
                )->searchable(),

            ])->paginated([10, 25, 50, 100, 500, 1000, 2000])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    BulkAction::make('Activate')->color('success')->icon('heroicon-o-circle-stack')
                        ->action(fn(Collection $records) => $records->each->update(['active' => true]))
                        ->deselectRecordsAfterCompletion(),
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
            'index' => Pages\ListComments::route('/'),
            'create' => Pages\CreateComment::route('/create'),
            'edit' => Pages\EditComment::route('/{record}/edit'),
        ];
    }
}
