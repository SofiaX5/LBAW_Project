<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class AdminReportController extends Controller
{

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
    public function updateDel(string $id){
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

        
        
        // Update report
        $report->status = 'Resolved';
        $report->admin_id = Auth::guard('admin')->id();
        $report->save();

        return redirect()->route('admin.reports.show', $id)
                         ->with('success', 'The report has been marked as resolved.');
    }

    // Here we resolve the report but we keep the event
    public function updateKeep(string $id){
        $report = Report::find($id);
        if (!$report) return redirect()->route('admin.reports.index')->with('error', 'Report not found.');      

        // Update report
        $report->status = 'Resolved';
        $report->admin_id = Auth::guard('admin')->id();
        $report->save();

        return redirect()
            ->route('admin.reports.show', $id)
            ->with('success', 'The report has been marked as resolved.');
    }

}
