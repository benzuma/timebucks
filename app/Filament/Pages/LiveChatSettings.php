<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Cache;

class LiveChatSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Live chat';

    protected static ?int $navigationSort = 1;

    protected static string $view = 'filament.pages.live-chat-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'provider' => Cache::get('live_chat_provider', 'chatroom'),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('provider')
                    ->label('Floating chat button')
                    ->options([
                        'chatroom' => 'Chatroom icon',
                        'tawk' => 'Tawk.to live chat',
                        'hidden' => 'Hidden',
                    ])
                    ->required()
                    ->native(false)
                    ->helperText('Choose whether the floating chat button opens the app chatroom, loads Tawk.to, or stays hidden.'),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();

        Cache::forever('live_chat_provider', $data['provider']);

        Notification::make()
            ->title('Live chat settings saved')
            ->success()
            ->send();
    }
}
