<?php

namespace App\Http\Controllers;

use App\Events\OrderCreated;
use App\Events\TestMessage;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function sendMessage(Request $request)
    {
        $message = $request->input('message', 'Salom AnyCable!');

        // Event-ni ishga tushurish
        broadcast(new TestMessage($message));
        OrderCreated::dispatch();

        return response()->json([
            'status' => 'success',
            'message' => 'Xabar yuborildi: '.$message,
        ]);
    }

    public function testPage()
    {
        return view('test');
    }
}
