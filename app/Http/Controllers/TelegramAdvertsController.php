<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\TelegramHelper;
use App\Models\TelegramAdvert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TelegramAdvertsController extends Controller
{
    public static function sendAdverts()
    {

        $adverts = TelegramAdvert::where('active', true)->get();

        $completedAdverts = Cache::has('telegramAdverts') ?  [...Cache::get('telegramAdverts')] : [];
        $advert = $adverts->random();

        $completedAdverts = array_filter($completedAdverts, function ($value) use ($adverts) {

            return $adverts->where('id', $value)->first();
        });

        if (count($completedAdverts) < $adverts->count()) {
            while (in_array($advert['id'], $completedAdverts)) {
                $advert = $adverts->random();
            }
        } else {
            $completedAdverts = [];
        }

        array_push($completedAdverts, $advert['id']);
        Cache::put('telegramAdverts', $completedAdverts);


        if ($advert['content']) {
            $response =  TelegramHelper::sendMessage($advert['content']);
            $messageId = $response['result']['message_id'];

            if (!Cache::has('activeTelegramAdverts')) {
                $activeAdverts = [$messageId];
            } else {
                $activeAdverts = Cache::get('activeTelegramAdverts');
                array_push($activeAdverts, $messageId);
            }

            Cache::put('activeTelegramAdverts', $activeAdverts);
        }
    }

    public static function deleteMessages()
    {
        $activeAdverts = Cache::get('activeTelegramAdverts');

        foreach ($activeAdverts as $advert) {

            TelegramHelper::deleteMessage($advert);

            Cache::put('activeTelegramAdverts', []);
        }
    }
}
