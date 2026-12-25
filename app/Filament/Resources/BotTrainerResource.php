<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BotTrainerResource\Pages;
use App\Models\BotUnmatchedMessage;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/**
 * The Bot Trainer: every message a member wrote that the assistant could not
 * place on a topic, and could only answer with its acknowledgement. Reading a
 * run of them shows the desk the words the assistant is still missing, so its
 * routing can be taught from real questions rather than guessed ones.
 */
class BotTrainerResource extends Resource
{
    protected static ?string $model = BotUnmatchedMessage::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Bot Trainer';

    protected static ?string $modelLabel = 'Missed message';

    protected static ?string $pluralModelLabel = 'Bot Trainer';

    protected static ?string $navigationGroup = 'Support';

    public static function getNavigationBadge(): ?string
    {
        try {
            $count = BotUnmatchedMessage::query()->whereNull('reviewed_at')->count();
        } catch (\Throwable $e) {
            return null;
        }

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Textarea::make('message')
                ->label('The message the assistant could not answer')
                ->rows(4)
                ->disabled()
                ->columnSpanFull(),

            Placeholder::make('member')
                ->label('Member')
                ->content(fn (?BotUnmatchedMessage $record): string => $record?->user?->email ?? '—'),

            Placeholder::make('channel_label')
                ->label('Channel')
                ->content(fn (?BotUnmatchedMessage $record): string => $record?->channel === 'telegram' ? 'Telegram' : 'Site chat'),

            Placeholder::make('assistant')
                ->label('Assistant track')
                ->content(fn (?BotUnmatchedMessage $record): string => $record?->persona ? 'Assistant '.$record->persona : '—'),

            Placeholder::make('language_label')
                ->label('Language')
                ->content(fn (?BotUnmatchedMessage $record): string => $record?->language ?? '—'),

            DateTimePicker::make('reviewed_at')
                ->label('Reviewed at')
                ->helperText('Set this once the words have been folded into the assistant, so the list stops flagging it.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('When')->since()->sortable(),

                TextColumn::make('channel')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => $state === 'telegram' ? 'Telegram' : 'Site chat')
                    ->color(fn (string $state): string => $state === 'telegram' ? 'info' : 'gray'),

                TextColumn::make('user.email')->label('Member')->searchable()->copyable(),

                TextColumn::make('message')
                    ->label('The message the assistant could not answer')
                    ->wrap()
                    ->searchable()
                    ->limit(140),

                TextColumn::make('persona')->label('Assistant track')->badge(),

                TextColumn::make('language')->label('Lang')->badge(),

                IconColumn::make('reviewed_at')->label('Reviewed')->boolean(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('channel')
                    ->options(['site' => 'Site chat', 'telegram' => 'Telegram']),

                SelectFilter::make('persona')
                    ->label('Assistant track')
                    ->options(collect(range(1, 9))->mapWithKeys(fn ($n) => [$n => 'Assistant '.$n])->all()),

                Filter::make('unreviewed')
                    ->label('Still to review')
                    ->query(fn (Builder $query): Builder => $query->whereNull('reviewed_at')),
            ])
            ->actions([
                Tables\Actions\Action::make('review')
                    ->label('Mark reviewed')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn (BotUnmatchedMessage $record): bool => $record->reviewed_at === null)
                    ->action(fn (BotUnmatchedMessage $record) => $record->forceFill(['reviewed_at' => now()])->save()),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBotTrainer::route('/'),
            'edit' => Pages\EditBotTrainer::route('/{record}/edit'),
        ];
    }
}
