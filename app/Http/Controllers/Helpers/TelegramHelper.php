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

        // dd($message);
        $response = Http::post("https://api.telegram.org/bot{$telegramBotToken}/sendMessage", [
            'chat_id' =>  config('app.telegram-chat-id'),
            'text' => $message,
            'parse_mode' => 'markdown',
        ]);

        // dd($response->json());
        return $response->json();
    }

    public static function sendImage($image, $caption = null)
    {
        $telegramBotToken = config('app.telegram-bot-token');

        $responseImage = Http::post("https://api.telegram.org/bot{$telegramBotToken}/sendPhoto", [
            'chat_id' => config('app.telegram-chat-id'),
            'photo' => $image,
            'caption' => $caption,
        ]);

        return $responseImage->json();
    }

    public static function deleteMessage($messageId)
    {

        $telegramBotToken = config('app.telegram-bot-token');

        $response = Http::post("https://api.telegram.org/bot{$telegramBotToken}/deleteMessage", [
            'chat_id' => config('app.telegram-chat-id'),
            'message_id' => $messageId,
        ]);

        return $response->json();
    }

}
