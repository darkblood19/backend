<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Events\ChatMessageSent;

Route::post('/chat/send', function (Request $request) {
    event(new ChatMessageSent(
        $request->message,
        $request->from
    ));

    return response()->json([
        'status' => 'ok'
    ]);
});
