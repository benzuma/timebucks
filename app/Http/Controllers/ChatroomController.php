<?php

namespace App\Http\Controllers;

use App\Events\NewChatroomMessage;
use App\Models\Chatroom;
use App\Models\Country;
use App\Support\Translation;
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
            'status' => Chatroom::FLAGGED,
            'lang' => auth()->user()->language ?: detectLanguageFromRequest() ?: 'en',

        ]);


        if (in_array(auth()->user()->email, config('app.superadmins'))) {
            $message->update(['status' => Chatroom::APPROVED]);
        }


        return $message;
    }

    /**
     * Translate a batch of chatroom messages into the current viewer's language
     * so users read every message in their own language while the original is
     * still available on demand.
     */
    public function translate(Request $request)
    {
        $request->validate([
            'ids' => 'required|array|max:50',
            'ids.*' => 'integer',
        ]);

        $viewerLang = auth()->user()->language ?: 'en';

        if (Translation::isEnglish($viewerLang)) {
            return ['translations' => []];
        }

        $translations = [];

        foreach (Chatroom::whereIn('id', $request->ids)->get() as $message) {
            if ($message->lang && ! Translation::isEnglish($message->lang)) {
                $result = Translation::translateIfDifferent($message->getRawOriginal('message'), $viewerLang);

                if ($result) {
                    $translations[$message->id] = $result['text'];
                }
            }
        }

        return ['translations' => $translations];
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
                    $item['sender'] = (int) $item['sender'];

                    $latestUserChat = Chatroom::where('conversation_id', $conversationId)
                        ->where('sender_id', $item['sender'])
                        ->first();

                    // Prefer the name written in the script so a user's name and
                    // language always match. Fall back to a previous message in
                    // this conversation, then to a random name for legacy files.
                    $senderName = $item['name']
                        ?? ($latestUserChat ? $latestUserChat['sender_name'] : null)
                        ?? self::getRandomName();

                    // The script authors each line in the speaker's own
                    // language; "base" is the same line in canonical English,
                    // which is what the viewer UI translates on the fly.
                    $native = $item['message'];
                    $base = $item['base'] ?? $native;

                    $chatRoom = Chatroom::create([
                        'message' => $base,
                        'original' => $native,
                        'lang' => $item['lang'] ?? null,
                        'sender_id' => $item['sender'],
                        'type' => Chatroom::SYSTEM,
                        'sender_name' => $senderName,
                        'conversation_id' => $conversationId,
                        'status' => Chatroom::APPROVED,

                    ]);

                    // Flip the "script finished" flag before broadcasting so a
                    // broadcast failure can never wedge the player and stop all
                    // future scripts from starting.
                    if ($index === $lastIndex && $chatIndex === $lastChat) {
                        Cache::forever('chatroomIsActive', false);
                    }

                    NewChatroomMessage::dispatch($chatRoom->fresh());
                })->delay($delay);

                // Space messages 1 to 10 minutes apart (rule 1).
                $delay += fake()->numberBetween(60, 10 * 60);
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
