<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WithdrawTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class TestController extends Controller
{
    public static function createFakeUsers($count = 0)
    {

        for ($i = 0; $i < $count; $i++) {

            $user = User::create([
                'name' => fake()->firstName(),
                'email' =>  fake()->boolean() ? fake()->firstName() . fake()->lastName() . '@gmail.com' : fake()->lastName() . fake()->firstName() . '@gmail.com',
                'password' => Hash::make('demodemo'),
                'ip_address' => fake()->ipv4(),
            ]);

            $user->account()->create();

            $user->referral()->create([
                'code' => fake()->randomNumber(8),
                'has_postpaid_loan' => false,
            ]);
        }
    }

    public function index(Request $request)
    {

        $data['unreadTicketsCount'] = Ticket::when($request->haveprocessingtransactions == 'true', function ($query) {
            return $query->whereHas('user.transactions', function ($query) {
                $query->where('status', Transaction::PROCESSING);
            }, '>', 0);
        })->when($request->referrals == 'true', function ($query) {
            return $query->whereHas('user.referees');
        })->whereExists(function ($query) {
            $query->select(DB::raw(1))
                ->from('ticket_messages')
                ->whereColumn('ticket_messages.ticket_id', '=', 'tickets.id')
                ->where('ticket_messages.sent_by', '=', DB::raw('tickets.user_id'))
                ->where('ticket_messages.viewed', false);
        })->count();



        $data['tickets'] = $this->adminTickets();
        return view('test', compact('data'));
    }

    static function generateRandomNonNegativeNumbers($totalSum, $count)
    {
        $numbers = [];

        for ($i = 0; $i < $count - 1; $i++) {
            // Generate a random float value with 3 decimal places
            $random = mt_rand(1, ceil($totalSum * 1000 / ($count - $i))) / 1000;
            $numbers[] = $random;
            $totalSum -= $random;
        }

        // The last number ensures the total sum is exactly $totalSum
        $numbers[] = round($totalSum, 3);

        // Shuffle the numbers to randomize their order
        shuffle($numbers);

        return $numbers;
    }



    public static function videoId(string $url): ?string
    {
        $parts = parse_url($url);
        if (!$parts) return null;

        $host = $parts['host'] ?? '';

        // youtu.be/VIDEO_ID
        if (str_contains($host, 'youtu.be')) {
            $path = trim($parts['path'] ?? '', '/');
            return $path ?: null;
        }

        // youtube.com/watch?v=VIDEO_ID
        if (str_contains($host, 'youtube.com')) {
            parse_str($parts['query'] ?? '', $q);
            if (!empty($q['v'])) return $q['v'];

            // youtube.com/shorts/VIDEO_ID
            $path = $parts['path'] ?? '';
            if (preg_match('#/shorts/([^/]+)#', $path, $m)) return $m[1];
        }

        return null;
    }

    // PT#H#M#S -> seconds
    public static function iso8601ToSeconds(string $iso): int
    {
        if (!preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/', $iso, $m)) {
            return 0;
        }
        $h = (int)($m[1] ?? 0);
        $min = (int)($m[2] ?? 0);
        $s = (int)($m[3] ?? 0);

        return ($h * 3600) + ($min * 60) + $s;
    }
}
