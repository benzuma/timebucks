<?php

namespace App\Providers;

use App\Models\Chatroom;
use App\Models\Comment;
use App\Models\User;
use App\Observers\ChatroomObserver;
use App\Observers\CommentObserver;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Laravel\Pulse\Facades\Pulse;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {

        Chatroom::observe(ChatroomObserver::class);


        Pulse::user(fn($user) => [
            'name' => $user->name,
            'extra' => $user->email,
            // 'avatar' => $user->,
        ]);

        Comment::observe(CommentObserver::class);



        Gate::define('viewPulse', function (User $user) {
            return in_array($user->email, config('app.superadmins'));
        });
    }
}
