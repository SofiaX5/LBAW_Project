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

    public function index(){
        $reports = Report::with(['reporter', 'event', 'admin'])
        ->orderBy('date_time', 'desc')
        ->paginate(10);

        return view('pages.adminReports', compact('reports'));
    }

    public function show(string $id){
        $report = Report::with(['reporter', 'event', 'admin'])->find($id);
        if ($report) {
            return view('pages.adminReport', compact('report'));        
        }else {
            return redirect()->route('admin.reports.index')->with('error', 'Report not found.');
        }
        
    }
    
    // Here we resolve the report while deleting the event also
    public function updateDelEvent(string $id){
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

        return $this->solveReport($id);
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

        return $this->solveReport($id);        
    }

    public function updateBlockUser(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');      

        $user = $report->reported;
        if (!$user) return redirect()->route('admin.reports.show', $id)
                                        ->with('error', 'User already deleted.');
        if ($user->blocked) return redirect()->route('admin.reports.show', $id)
                                        ->with('error', 'User already blocked.');

        $user->blocked = true;
        $user->save();

        return $this->solveReport($id);
    }

    public function updateUnblockUser(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');      

        $user = $report->reporter;
        if (!$user) return redirect()->route('admin.reports.show', $id)
                                        ->with('error', 'User already deleted.');
        if (!$user->blocked) return redirect()->route('admin.reports.show', $id)
                                        ->with('error', 'User already unblocked.');

        $user->blocked = false;
        $user->save();

        return $this->solveReport($id);
    }

    public function updateVerifyUser(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->back()->with('error', 'Report not found.');  
        
        $user = $report->reporter;
        if ($user->verified_host) return redirect()->back()
                                        ->with('error', 'User already verified.');
        
        $user->verified_host = true;
        $user->save();

        return $this->solveReport($id);
    }

    public function updateSolveReport(string $id){
        return $this->solveReport($id);
    }

}
