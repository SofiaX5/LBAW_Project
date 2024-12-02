<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Report;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;

class AdminReportController extends Controller
{

    public function index(Request $request){
        $reports = Report::with(['reporter', 'event', 'admin'])
        ->orderBy('date_time', 'desc')
        ->paginate(10);

        return view('pages.adminReports', compact('reports'));
    }

    public function show(string $id){
        $report = Report::with(['reporter', 'event', 'admin'])->findOrFail($id);
        return view('pages.adminReport', compact('report'));
    }

    public function updateDel(string $id){
        $event = Event::find($id);
        try {
            $event->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.reports.show', $id)
                             ->with('error', 'An error occurred while deleting the event.');
        }
        $report = Report::findOrFail($id);
        $adminId = auth('admin')->id();
        $report->status = 'Resolved';
        $report->admin_id = Auth::guard('admin')->id();
        $report->save();

        return redirect()
            ->route('admin.reports.show', $id)
            ->with('success', 'The report has been marked as resolved.');
    }

    public function updateKeep(string $id){
        $report = Report::findOrFail($id);
        $adminId = auth('admin')->id();
        $report->status = 'Resolved';
        $report->admin_id = Auth::guard('admin')->id();
        $report->save();

        return redirect()
            ->route('admin.reports.show', $id)
            ->with('success', 'The report has been marked as resolved.');
    }


}
