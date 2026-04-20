<?php

namespace App\Http\Controllers;

use App\Events\NewChatroomMessage;
use App\Models\Chatroom;
use App\Models\Country;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

use function Laravel\Prompts\error;

class ChatroomController extends Controller
{
    public function index(Request $request)
    {

        $data['items'] = Chatroom::where(function ($query) {
            $query->where('user_id', auth()->id());
        })->orWhere('status', Chatroom::APPROVED)
            ->orderBy('id', 'desc')->paginate(30);

        $data['onlineUsers'] = Cache::get('chatroomOnlineUsers');
        $data['chatroomIsActive'] = Cache::get('chatroomIsActive');


        if ($request->json) {
            return $data['items'];
        }

        return view('pages.chatroom', compact('data'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'message' => 'required',
        ]);

        $message = Chatroom::create([
            'user_id' => auth()->id(),
            'message' => $request->message,
            'type' => Chatroom::USER,
            'sender_name' => auth()->user()->name,
            'status' => Chatroom::PENDING,

        ]);


        if (in_array(auth()->user()->email, config('app.superadmins'))) {
            $message->update(['status' => Chatroom::APPROVED]);
        }


        return $message;
    }

    public static function handleChats()
    {


        $currentFile = Cache::get('currentChatroomFile');

        $chatroomFile = storage_path('chatroom/' . $currentFile . '.json');
        $chatsJsonData = file_get_contents($chatroomFile);
        $decodedChats = json_decode($chatsJsonData, true);
        $chatsCollection = collect($decodedChats);

        $delay = 0;

        Cache::forever('chatroomIsEnabled', true);


        $lastChat = $chatsCollection->count() - 1;
        foreach ($chatsCollection as $chatIndex => $conversation) {
            $conversationId = fake()->randomNumber(5);

            $lastIndex = count($conversation) - 1;
            Cache::forever('chatroomIsActive', true);

            foreach ($conversation as $index => $item) {

                dispatch(function () use ($item, $conversationId, $index, $lastIndex, $chatIndex, $lastChat) {
                    $latestUserChat = Chatroom::where('conversation_id', $conversationId)
                        ->where('sender_id', $item['sender'])
                        ->first();

                    $item['sender'] = (int) $item['sender'];

                    $chatRoom = Chatroom::create([
                        'message' => $item['message'],
                        'sender_id' => $item['sender'],
                        'type' => Chatroom::SYSTEM,
                        'sender_name' => $latestUserChat ? $latestUserChat['sender_name'] : self::getRandomName(),
                        'conversation_id' => $conversationId,
                        'status' => Chatroom::APPROVED,

                    ]);

                    NewChatroomMessage::dispatch($chatRoom->fresh());

                    if ($index === $lastIndex && $chatIndex === $lastChat) {
                        Cache::forever('chatroomIsActive', false);
                    }
                })->delay($delay);

                $delay += fake()->numberBetween(60 * 2, 15 * 60);
            }
        }
    }


    static function getRandomName($country = null)
    {
        $filePath = storage_path('random_users.json');
        $jsonData = file_get_contents($filePath);
        $decodedData = json_decode($jsonData, true);
        $collection = collect($decodedData)->filter(function ($item) {
            return !empty($item['names']);
        });

        // dd($collection);
        // dd();

        $country = $country ?? Country::whereIn('flag', $collection->pluck('flag')->toArray())->inRandomOrder()->first();
        $flagUrl = $country->flag; // You can change this to any URL

        $country = $collection->firstWhere('flag', $flagUrl);

        $names = collect($country['names']);

        $firstname  =  null;
        for ($i = 0; $i < 20; $i++) {
            $nameParts = explode(' ', $names->random());
            if (count($nameParts) > 1) {
                $firstname = $nameParts[1];
                break;
            }
        }

        $secondName = null;
        for ($i = 0; $i < 20; $i++) {
            $nameParts = explode(' ', $names->random());
            if (count($nameParts) > 1) {
                $secondName = $nameParts[1];
                break;
            }
        }

        return  fake()->boolean(fake()->numberBetween(20, 80)) ? $firstname : $firstname . ' ' . $secondName;
    }
}
