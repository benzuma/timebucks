<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\TelegramHelper;
use Illuminate\Http\Request;

class TelegramAnnouncementsHelper extends TelegramHelper
{
    public static function sendAnnouncement()
    {
        $announcements = TelegramAnnouncement::where('active', true)->get();

        $completedAnnouncements = Cache::has('announcements') ?  [...Cache::get('announcements')] : [];
        $announcement = $announcements->random();

        $completedAnnouncements = array_filter($completedAnnouncements, function ($value) use ($announcements) {

            return $announcements->where('id', $value)->first();
        });

        if (count($completedAnnouncements) < $announcements->count()) {
            while (in_array($announcement['id'], $completedAnnouncements)) {
                $announcement = $announcements->random();
            }
        } else {
            $completedAnnouncements = [];
        }

        array_push($completedAnnouncements, $announcement['id']);
        Cache::put('announcements', $completedAnnouncements);

        if (count($announcement['images']) > 0) {

            var_dump($announcement['images']);

            foreach ($announcement['images'] as $image) {
                (new TelegramController())->sendImage(url('/storage/' . $image));
            }
        }

        if ($announcement['content']) {
            var_dump($announcement['content']);

            (new TelegramController())->send($announcement['content']);
        }
    }
}
