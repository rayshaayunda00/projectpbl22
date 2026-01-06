<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Auth\Events\Login;
use Carbon\Carbon;
use Illuminate\Support\Facades\Event;


class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        // 'App\Events\ExampleEvent' => [
        //     'App\Listeners\ExampleListener',
        // ],
    ];

    public function boot()
{
    Event::listen(Login::class, function ($event) {
        $event->user->update([
            'last_login_at' => Carbon::now('Asia/Jakarta')
        ]);
    });
}
}
