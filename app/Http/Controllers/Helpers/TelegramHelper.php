<?php

namespace App\Http\Controllers\Helpers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramHelper extends Controller
{
    public static function sendMessage($message)
    {
        $telegramBotToken = config('app.telegram-bot-token');

        $response = Http::post("https://api.telegram.org/bot{$telegramBotToken}/sendMessage", [
            'chat_id' =>  config('app.telegram-chat-id'),
            'text' => $message,
            'parse_mode' => 'markdown',
        ]);

        return $response->json();
    }

    public static function sendImage($image, $caption)
    {
        $telegramBotToken = config('app.telegram-bot-token');

        $responseImage = Http::post("https://api.telegram.org/bot{$telegramBotToken}/sendPhoto", [
            'chat_id' => config('app.telegram-chat-id'),
            'photo' => $image,
            'caption' => $caption,
        ]);

        return $responseImage->json();
    }

    public static function sendTransactionMessage($transaction)
    {
        $message = "{$transaction->data['id']} Classified
Confirmed withdrawal to  {$transaction->data['name']} from {$transaction->data['country']}
        
Appropriate method for the user {$transaction->data['method']}. 
        
Delivered on {$transaction->data['time']}
Total delay time {$transaction->data['delay']} (Random hours: from 15 to 48 hours. Random minutes from 0 to 60 minutes)";
    }
}
