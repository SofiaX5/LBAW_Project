<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BroadcastController extends Controller
{
    public function authorizeChannel(Request $request)
    {
        $user = User::find($request->user_id); 

        if ($user && $user->id === Auth::id()) {
            return response()->json(['auth' => true]);
        }

        return response()->json(['auth' => false], 403);
    }
}
