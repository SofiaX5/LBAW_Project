<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use App\Traits\AdminTrait;

class AdminReportController extends Controller
{
    use AdminTrait;

    public function index(Request $request)
    {
        $query = Report::with(['reporter', 'event', 'admin']);

        if ($request->has('type') && $request->type != 'all') {
            if ($request->type == 'event') {
                $query->where('type', 'Event');
            } else if ($request->type == 'user') {
                $query->where('type', 'User');
            } else if ($request->type == 'verified_host') {
                $query->where('type', 'Verified Host');
            } else if ($request->type == 'appeal_unblock') {
                $query->where('type', 'Appeal Unblock');
            }
        }

        if ($request->has('status') && $request->status != 'all') {
            if ($request->status == 'resolved') {
                $query->where('status', 'Resolved');
            } else if ($request->status == 'pending') {
                $query->where('status', 'Pending');
            } 
        }

        if ($request->has('date_time')) {
            $query->orderBy('date_time', $request->date_time);
        } else {
            $query->orderBy('date_time', 'desc');
        }


        $reports = $query->paginate(10)->appends($request->all());

        return view('pages.adminReports', compact('reports'));
    }

    public function show(string $id)
    {
        $report = Report::with(['reporter', 'event', 'admin'])->find($id);

        if ($report) return view('pages.adminReport', compact('report'));        
        else return redirect()->route('admin.reports.index')->with('error', 'Report not found.');
    }
    
    // Here we resolve the report while deleting the event also
    public function updateDelEvent(string $id)
    {
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');

        $event = $report->event;
        if (!$event) return redirect()->route('admin.reports.show', $id)
                                        ->with('error', 'Event already deleted.');       

        // Delete event
        try {
            $event->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.reports.show', $id)
                             ->with('error', 'An error occurred while deleting the event.');
        }

        return $this->solveReport($id); // Use of admin trait
    }

    // Here we resolve the report while deleting the user also
    public function updateDelUser(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');

        $user = $report->reported;
        if (!$user) return redirect()->route('admin.reports.show', $id)
                                        ->with('error', 'User already deleted.');       

        // Delete user
        try {
            $user->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.reports.show', $id)
                             ->with('error', 'An error occurred while deleting the user.');
        }

        return $this->solveReport($id); // Use of admin trait    
    }

    // Here we resolve the report while blocking user account
    public function updateBlockUser(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');      

        $this->blockUser($report->reported); // Use of admin trait
        return $this->solveReport($id); // Use of admin trait
    }

    // Here we resolve the report while unblocking user account
    public function updateUnblockUser(string $id)
    {
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');      

        $this->unblockUser($report->reported); // Use of admin trait
        return $this->solveReport($id); // Use of admin trait
    }

    // Here we resolve the report while seting user as verified host
    public function updateVerifyUser(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->back()->with('error', 'Report not found.');  
        
        $user = $report->reported;
        if ($user->verified_host) return redirect()->back()->with('error', 'User already verified.');
        
        $user->verified_host = true;
        $user->save();

        return $this->solveReport($id); // Use of admin trait
    }

    // Here we just resolve the report without second actions
    public function updateSolveReport(string $id)
    {
        return $this->solveReport($id); // Use of admin trait
    }

}
