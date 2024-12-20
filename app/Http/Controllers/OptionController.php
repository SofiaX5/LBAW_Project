<?php

namespace App\Http\Controllers;

use App\Models\Option;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

class OptionController extends Controller
{
    public function answer(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'option_id' => 'required|exists:option,id'
        ]);

        $option = Option::findOrFail($request->option_id);
        $poll = $option->poll;

        if (\Auth::guard('admin')->check()) $user_check = \Auth::guard('admin')->getUser();
        else $user_check = Auth::user();

        if ($user_check->cannot('answer',  $poll)) return redirect()->route('unauthorized');
        $option->answers()->attach(Auth::user()->id);
        return response()->json(['status' => 'success', 'count' => $option->answers_count, 'percentage' => round(($option->answers_count / $poll->options->sum('answers_count'))*100)]);
    }
}
