<?php

namespace App\Http\Controllers;

use App\Traits\UserTrait;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Report;
use Illuminate\Support\Facades\Gate;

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
        if (Gate::allows('view',User::class)) {
            return $this->ShowUserAccount($id);
        }
        return redirect()->route('login.form')->with('error', 'Login to see user accounts.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id)
    {
        $user = User::find($id);
        $this->authorize('edit', $user);
        return $this->EditUserAccount($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);
        $this->UpdateUserAccount($request, $id);
        return redirect()->route('users.show', ['id' => $id])
                ->with('success', 'Profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        $user = User::find($id);
        $this->authorize('delete', $user);
        
        $user = User::find($id);
        try {
            $user->delete();
            return redirect()->route('login.form')
                             ->with('success', 'Account deleted with sucess.');
        } catch (\Exception $e) {

            return redirect()->route('users.show')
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

    public function notifications(int $id)
    {
        $user = User::find($id);
        
        return view('pages.notifications');
    }

    public function report(Request $request, $id){
        //$this->authorize('report', $user);

        $validatedData = $request->validate([
            'message' => 'required|string',
        ]);
        Report::create([
            'reporter_id' => auth()->id(),
            'reported_id' => $id,
            'message' => $validatedData['message'],
            'type' => 'User',
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully!');
    }

    public function reportVerified(Request $request){
        //$this->authorize('report', $user);

        $validatedData = $request->validate([
            'message' => 'required|string',
        ]);
        Report::create([
            'reporter_id' => auth()->id(),
            'message' => $validatedData['message'],
            'type' => 'Verified Host',
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully!');
    }

    public function submitAppeal(Request $request){

        $validated = $request->validate([
            'message' => 'required|string|min:10|max:1000',
        ]);

        Report::create([
            'reporter_id' => auth()->id(),
            'message' => $validated['message'],
            'type' => 'Appeal Unblock',
            'status' => 'Pending',
        ]);

        return redirect()->route('blocked')->with('success', 'Your appeal has been submitted and is under review.');
    }
    
}
