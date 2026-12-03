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
        \App\Support\DataRetention::configure();
        // Central upload security controls.
        $this->app->bind(\App\Contracts\MalwareScanner::class, \App\Services\ClamAvScanner::class);
        \App\Support\UploadComponents::configure();
        $uploadKernel = $this->app->make(\Illuminate\Contracts\Http\Kernel::class);
        $uploadKernel->pushMiddleware(\App\Http\Middleware\BlockUnusedSignatureUploads::class);
        $uploadKernel->appendMiddlewareToGroup('web', \App\Http\Middleware\ValidateUploads::class);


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
