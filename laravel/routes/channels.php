<?php

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.User.{userid}', function ($user, $id) {
    return (int) $user->userid === (int) $id;
});

Broadcast::channel('App.Petugas.{kantorid}', function ($petugas, $kantorid) {
    // dd($petugas);
    return (int) $petugas->kantorid == (int) $kantorid;
});

Broadcast::channel('chat', function ($user) {
    return true;
});
