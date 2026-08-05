<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Helpers\CountryHelper;
use App\Models\Category;
use App\Models\Comment;
use App\Models\FakeComment;
use App\Models\Video;
use App\Services\WatchTimeService;
use Illuminate\Http\Request;

class VideosController extends Controller
{
    public function watch($id)

    {
        CountryHelper::handleUserAddress();
        $data['video'] =  Video::where('code', $id)->firstOrFail();
        $data['categories'] =  Category::with('videos')->whereId($data['video']->category_id)->get()->map(function ($item) {

            $item->name = 'Related videos';
            return $item;
        });

        $data['fakeComments'] = $data['video']->fakeComments


            ->where('type', Comment::VIDEO)
            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'content' => $item->content,
                    'created_at' => $item->created_at,
                    'date' => $item->date,

                ];
            });

        $data['comments'] = Comment::where('video_id', $data['video']['id'])->where(function ($query) {
            $query->where('active', true)->orWhere('user_id', auth()->id());
        })

            ->where('type', Comment::VIDEO)
            ->with('user')->latest()->get()->map(function ($item) {
                $data['name'] =  explode(' ', $item->user->name)[0];
                $data['content'] = $item->content;
                $data['real'] = true;
                $data['date'] = $item->date;
                $data['created_at'] = $item->created_at;
                return $data;
            });


        $data['comments'] = collect($data['comments'])
            ->push(...$data['fakeComments']) // Add the fake comment
            ->sortByDesc('created_at') // Sort by created_at (latest first)
            ->values(); // Reindex collection
        // ->toArray();


        setUserCountry();


        // dd($data['comments']);
        $data['watchTime'] = (int) auth()->user()->account->watch_time;
        return view('pages.watch-video', compact('data'));
    }


    private $data;

    public function watchTime(Request $request)
    {
        $request->validate([
            'videoId' => 'required',
            'time' => 'required|integer|min:0',
        ]);

        return app(WatchTimeService::class)->record(
            $request->user(),
            $request->videoId,
            (int) $request->time
        );
    }

    public function createComment(Request $request)
    {
        $request->validate([
            'video' => 'required',
            'content' => 'required',
            // 'user'=>'required',
        ]);

        $video =  Video::where('code', $request->video)->firstOrFail();

        $video->comments()->create([
            'content' => $request->content,
            'user_id' => auth()->id(),
            'type' => Comment::VIDEO
        ]);

        $data['fakeComments'] = $video->fakeComments
            ->where('type', Comment::VIDEO)

            ->map(function ($item) {
                return [
                    'name' => $item->name,
                    'content' => $item->content,
                    'created_at' => $item->created_at
                ];
            });

        $video = Video::where('code', $request->video)->firstOrFail();
        $data['realComments'] =  $video->comments()->where(function ($query) {
            return $query->where('active', true)->orWhere('user_id', auth()->id());
        })
            ->where('type', Comment::VIDEO)

            ->with('user')->latest()->get()->map(function ($item) {
                $data['name'] =  explode(' ', $item->user->name)[0];
                $data['content'] = $item->content;
                $data['real'] = true;
                $data['created_at'] = $item->created_at;
                return $data;
            });

        return collect($data['realComments'])
            ->push(...$data['fakeComments']) // Add the fake comment
            ->sortByDesc('created_at') // Sort by created_at (latest first)
            ->values() // Reindex collection
            ->toArray();
    }



    public static function addFakeComment()
    {

        $commentsJsonFilePath = storage_path('fake_video_comments.json');
        $commentsJsonData = file_get_contents($commentsJsonFilePath);
        $decodedCommentsData = json_decode($commentsJsonData, true);
        $commentsCollection = collect($decodedCommentsData);


        $usersJsonFilePath = storage_path('random_users.json');
        $usersJsonData = file_get_contents($usersJsonFilePath);
        $decodedUserData = json_decode($usersJsonData, true);
        $usersCollection = collect($decodedUserData);



        $selectedCommentsGroup = $commentsCollection->random();

        $randomFlag = fake()->randomElement($selectedCommentsGroup['flags']);


        $selectedComment = fake()->randomElement($selectedCommentsGroup['comments']);
        // dd($selectedCommentsGroup);


        $firstname = explode(' ', fake()->randomElement($usersCollection->firstWhere('flag', $randomFlag)['names']))[0];

        $fakeComment =  FakeComment::create([
            'name' => $firstname,
            'content' => $selectedComment,
            'video_id' => Video::inRandomOrder()->first()->id,
            'type' => FakeComment::VIDEO,
        ]);


        // dd($fakeComment);

        // $country = $usersCollection->firstWhere('flag', $);
    }

    public function setDuration(Request $request)
    {

        $request->validate([
            'duration' => 'required',
            'videoId' => 'required',
        ]);

        $video = Video::where('code', $request->videoId)->update([
            'duration' => $request->duration
        ]);

        return true;
    }
}
