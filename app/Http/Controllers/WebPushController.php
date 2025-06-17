<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\VAPID;
use Minishlink\WebPush\WebPush;

class WebPushController extends Controller
{
    public function generateVapid()
    {
        return VAPID::createVapidKeys();
    }

    public static function sendPush($subscriptionData, $payload = null)
    {
        $subscriptionData = [
            'endpoint' => $subscriptionData['endpoint'],
            'publicKey' => $subscriptionData['keys']['p256dh'],  // p256dh
            'authToken' => $subscriptionData['keys']['auth'],  // auth
            'contentEncoding' => 'aesgcm', // or 'aes128gcm'
        ];

        $subscription = Subscription::create($subscriptionData);

        $webPush = new WebPush([
            'VAPID' => [
                'subject' => env('VAPID_SUBJECT', 'mailto:you@example.com'),
                'publicKey' => config('vapid.public_key'),
                'privateKey' => config('vapid.private_key'),
            ],
        ]);


        $payload =  json_encode($payload);

        $report = $webPush->sendOneNotification($subscription, $payload);


        if ($report->isSuccess()) {
            // dd('true');
            return $payload;
            return true;
        } else {
            return response()->json(['status' => 'failed', 'reason' => $report->getReason()], 500);
        }
    }

    public   function setWebPush(Request $request)
    {
        $validate = $request->validate([
            'sw' => 'required'
        ]);

        $user = $request->user();

        $user->update([
            'sw' => $request->sw,
        ]);

        return true;
    }
}
// {"endpoint":"","expirationTime":null,"keys":{"auth":"ToM4I4hOfRtiiyWX0mBIyQ","p256dh":""}}
