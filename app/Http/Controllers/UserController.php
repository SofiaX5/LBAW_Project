<?php

namespace App\Http\Controllers;

use App\Traits\UserTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class UserController extends Controller
{
    use UserTrait;

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id)
    {
        $this->authorize('show', Auth::user());
        return $this->ShowUserAccount($id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $this->authorize('edit', Auth::user());
        return $this->EditUserAccount($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $this->authorize('update', Auth::user());
        $this->UpdateUserAccount($request, $id);
        return redirect()->route('users.profile', ['id' => $id])
                ->with('success', 'Profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $user = User::find($id);
        $this->authorize('delete', Auth::user());
        try {
            $user->delete();
            return redirect()->route('login.form')
                             ->with('success', 'Account deleted with sucess.');
        } catch (\Exception $e) {
            dd($e);
            return redirect()->route('users.profile')
                             ->with('error', 'An error occurred while deleting your account.');
        }
    }


    public function myEvents(int $id)
    {

        $user = User::find($id);
        
        $eventsHost = $user->hostEvents()->withCount('attendees')->get(); 
        $eventsAttend = $user->futureEvents()->withCount('attendees')->get();
        $eventsAttended = $user->pastEvents()->withCount('attendees')->get();
        
        return view('pages.myEvents', ['eventsHost' => $eventsHost, 'eventsAttend' => $eventsAttend, 'eventsAttended' => $eventsAttended]);

    }
}
