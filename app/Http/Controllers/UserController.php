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

    public function show(int $id)
    {
        return $this->ShowUserAccount($id);
    }

    public function edit(int $id)
    {
        $user = User::find($id);
        $this->authorize('edit', $user);
        return $this->EditUserAccount($id);
    }

    public function update(Request $request, int $id)
    {
        $user = User::find($id);
        $this->authorize('update', $user);
        $this->UpdateUserAccount($request, $id);
        return redirect()->route('users.show', ['id' => $id])->with('success', 'Profile updated successfully!');
    }

    public function destroy(int $id)
    {
        $user = User::find($id);
        $this->authorize('delete', $user);
        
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
        $this->authorize('myEvents', $user);

        $eventsHost = $user->hostEvents()->withCount('attendees')->get(); 
        $eventsAttend = $user->futureEvents()->withCount('attendees')->get();
        $eventsAttended = $user->pastEvents()->withCount('attendees')->get();
        
        return view('pages.myEvents', ['eventsHost' => $eventsHost, 'eventsAttend' => $eventsAttend, 'eventsAttended' => $eventsAttended]);
    }

    public function notifications(int $id)
    {
        $user = User::find($id);
        $this->authorize('notifications', $user);
        
        return view('pages.notifications');
    }

    public function report(Request $request, $id){
        // Validation
        $validatedData = $request->validate([
            'message' => 'required|string',
        ]);

        // Create report
        Report::create([
            'reporter_id' => auth()->id(),
            'reported_id' => $id,
            'message' => $validatedData['message'],
            'type' => 'User',
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully!');
    }

    // Create report to ask to be verified host
    public function reportVerified(Request $request)
    {
        // If user has a closed event with at least 1000 attendees   
        if (!Auth::user()->hasEventWithMoreThan1000Attendees()){
            return redirect()->back()->with('error', 'Need 1000 attendees yet');
        }

        // Validation
        $validatedData = $request->validate([
            'message' => 'required|string',
        ]);
        
        // Create report
        Report::create([
            'reported_id' => Auth::user()->id,
            'message' => $validatedData['message'],
            'type' => 'Verified Host',
            'status' => 'Pending',
        ]);

        return redirect()->back()->with('success', 'Report submitted successfully!');
    }

    public function submitAppeal(Request $request)
    {
        $this->authorize('submitAppeal', Auth::user());

        // Validation
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);
        
        Report::create([
            'reported_id' => Auth::user()->id,
            'message' => $validated['message'],
            'type' => 'Appeal Unblock',
            'status' => 'Pending',
        ]);

        return redirect()->route('blocked')->with('success', 'Your appeal has been submitted and is under review.');
    }

    public function blocked(){
        return view('pages.blocked');
    }

}
